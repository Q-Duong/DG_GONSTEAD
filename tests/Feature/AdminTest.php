<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Dùng SQLite trong bộ nhớ để không bao giờ chạm vào database thật
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);
        DB::purge('sqlite');

        foreach ([
            '2014_10_12_000000_create_users_table',
            '2024_04_22_160553_create_temp_files_table',
            '2026_12_24_000001_create_blogs_table',
            '2026_12_24_000002_create_testimonials_table',
        ] as $migration) {
            $this->artisan('migrate', [
                '--database' => 'sqlite',
                '--path' => "database/migrations/$migration.php",
                '--force' => true,
            ])->assertExitCode(0);
        }

        Storage::fake('local');
        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    private function user(string $role = 'admin'): User
    {
        return User::forceCreate([
            'name' => 'Test',
            'email' => $role . '@example.com',
            'password' => Hash::make('test-password'),
            'role' => $role,
            'profile_id' => 1,
        ]);
    }

    public function test_public_maintenance_upload_and_register_routes_are_closed(): void
    {
        $this->post('/upload-image-ck')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->get('/clear-cache')->assertNotFound();
        $this->get('/clear/route')->assertNotFound();
        $this->get('/clear/cache')->assertNotFound();
    }

    public function test_admin_area_requires_an_admin(): void
    {
        $this->get('/admin/blog')->assertRedirect('/login');
        $this->post('/admin/file/upload-image-ck')->assertRedirect('/login');
        $this->actingAs($this->user('sale'))->get('/admin/blog')->assertForbidden();
    }

    public function test_login_and_logout(): void
    {
        $this->user();
        $this->get('/login')->assertOk();
        $this->post('/login', ['account_username' => 'admin@example.com', 'account_password' => 'wrong'])
            ->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', ['account_username' => 'admin@example.com', 'account_password' => 'test-password'])
            ->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/login')->assertRedirect('/admin/dashboard');

        $this->post('/admin/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_uploads_only_accept_images(): void
    {
        $this->actingAs($this->user());
        $php = UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;');

        $this->post('/admin/file/upload-image-ck', ['upload' => $php])->assertStatus(422);
        $this->post('/admin/file/process', ['blog_image' => $php])->assertStatus(422);
        $this->post('/admin/file/upload-image-ck')->assertStatus(422);

        // Nội dung là ảnh thật nhưng đặt đuôi .php
        $disguised = UploadedFile::fake()->createWithContent('shell.php', UploadedFile::fake()->image('a.png')->getContent());
        $this->post('/admin/file/upload-image-ck', ['upload' => $disguised])->assertStatus(422);

        $this->post('/admin/file/upload-image-ck', ['upload' => UploadedFile::fake()->image('a.png')])
            ->assertOk()->assertJson(['uploaded' => 1]);
    }

    public function test_blog_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->user());
        $this->get('/admin/blog/create')->assertOk();

        $upload = fn () => $this->post('/admin/file/process', ['blog_image' => UploadedFile::fake()->image('anh.png')])
            ->assertOk()->getContent();
        $data = fn ($folder) => ['blog_title' => 'Đau lưng', 'blog_content' => '<p>Nội dung</p>', 'blog_image' => $folder];

        $this->post('/admin/blog/store', $data($upload()))->assertRedirect('/admin/blog');
        $this->post('/admin/blog/store', $data($upload()))->assertRedirect('/admin/blog');
        $this->assertSame(['dau-lung', 'dau-lung-2'], Blog::orderBy('id')->pluck('blog_slug')->all());

        $blog = Blog::first();
        $oldImage = $blog->blog_image;
        Storage::assertExists('public/' . $oldImage);
        $this->get('/admin/blog')->assertOk()->assertSee('Đau lưng');
        $this->get("/admin/blog/edit/$blog->id")->assertOk()->assertSee('Đau lưng');
        $this->get('/tin-tuc/dau-lung')->assertOk()->assertSee($oldImage);

        // Không chọn ảnh mới thì giữ ảnh cũ
        $this->patch("/admin/blog/update/$blog->id", ['blog_title' => 'Đau cổ', 'blog_content' => 'Mới'])
            ->assertRedirect('/admin/blog');
        $blog->refresh();
        $this->assertSame('dau-co', $blog->blog_slug);
        $this->assertSame($oldImage, $blog->blog_image);

        $this->patch("/admin/blog/update/$blog->id", ['blog_title' => 'Đau cổ', 'blog_content' => 'Mới', 'blog_image' => $upload()])
            ->assertRedirect('/admin/blog');
        $blog->refresh();
        Storage::assertMissing('public/' . $oldImage);
        Storage::assertExists('public/' . $blog->blog_image);

        $this->delete("/admin/blog/delete/$blog->id")->assertRedirect('/admin/blog');
        Storage::assertMissing('public/' . $blog->blog_image);
        $this->assertSame(1, Blog::count());
    }

    public function test_missing_article_returns_404(): void
    {
        $this->get('/tin-tuc/khong-co')->assertNotFound();
    }

    public function test_testimonial_pages_open(): void
    {
        $this->actingAs($this->user());
        $this->get('/admin/testimonials')->assertOk();
        $this->get('/admin/testimonials/create')->assertOk();
    }
}
