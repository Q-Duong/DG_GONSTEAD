<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequestForm;
use App\Models\Blog;
use App\Models\TempFile;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    private $folder = 'blog';

    //Admin
    public function adminIndex()
    {
        $getAllBlog = Blog::orderBy('id', 'DESC')->paginate(10);

        return view('pages.admin.blog.index', compact('getAllBlog'));
    }

    public function create()
    {
        return view('pages.admin.blog.create');
    }

    public function store(BlogRequestForm $request)
    {
        $blog = new Blog();
        $this->fillBlog($blog, $request);
        $blog->save();

        return redirect()->route('admin.blog.index')->with('success', 'Thêm bài viết thành công');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('pages.admin.blog.edit', compact('blog'));
    }

    public function update(BlogRequestForm $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $this->fillBlog($blog, $request);
        $blog->save();

        return redirect()->route('admin.blog.index')->with('success', 'Cập nhật bài viết thành công');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $image = $blog->blog_image;
        $blog->delete();

        if ($image) {
            removeFileSource(getFolderForDestroyFile($image), true);
        }

        return redirect()->route('admin.blog.index')->with('success', 'Xóa bài viết thành công');
    }

    private function fillBlog(Blog $blog, BlogRequestForm $request)
    {
        if ($blog->blog_title !== $request->blog_title) {
            $blog->blog_title = $request->blog_title;
            $blog->blog_slug = $this->uniqueSlug($request->blog_title, $blog->id);
        }
        $blog->blog_content = $request->blog_content;

        // blog_image là mã thư mục tạm do FilePond trả về sau khi upload
        $file = $request->blog_image ? TempFile::firstWhere('folder', $request->blog_image) : null;
        if ($file) {
            $oldImage = $blog->blog_image;
            $blog->blog_image = moveFileSource($file->folder, $this->folder, $file->filename);
            $file->delete();

            if ($oldImage) {
                removeFileSource(getFolderForDestroyFile($oldImage), true);
            }
        }
    }

    private function uniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title) ?: 'bai-viet';
        $slug = $base;
        $i = 2;
        while (Blog::where('blog_slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    //Client
    public function index()
    {
        $blogs = Blog::orderBy('blogs.id', 'DESC')
            ->paginate(10);

        return view('pages.client.blog.index', compact('blogs'));
    }

    public function detail($blog_slug)
    {
        $blog = Blog::where('blog_slug', $blog_slug)->firstOrFail();

        return view('pages.client.blog.detail', compact('blog'));
    }
}
