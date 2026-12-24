<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Mail\AppointmentMail;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'array', 'cache.default' => 'array']);
        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    private function booking(): array
    {
        return [
            'name' => 'Khách thử',
            'phone' => '0900000000',
            'date' => now()->addDay()->toDateString(),
            'branch' => 'TP. Hồ Chí Minh',
        ];
    }

    public function test_dat_lich_gui_thu_cho_cskh(): void
    {
        Mail::fake();
        $this->postJson(route('contact.submit'), $this->booking())->assertOk()->assertJson(['status' => 'success']);
        Mail::assertSent(AppointmentMail::class, fn ($mail) => $mail->hasTo('Cskh@dggonstead.vn'));
    }

    public function test_loi_gui_thu_duoc_ghi_nhat_ky_va_bao_hotline(): void
    {
        $error = new \RuntimeException('smtp 535');
        Mail::shouldReceive('to')->andThrow($error);
        $this->mock(ExceptionHandler::class)->shouldReceive('report')->once()->with($error);

        $response = $this->postJson(route('contact.submit'), $this->booking())->assertStatus(500);
        $this->assertStringContainsString('1900 633 287', $response->json('message'));
    }
}
