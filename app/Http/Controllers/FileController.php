<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\TempFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FileController extends Controller
{
    private const IMAGE_RULES = 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120';

    public function process(Request $request)
    {
        //Blog
        $validator = Validator::make($request->allFiles(), ['blog_image' => self::IMAGE_RULES]);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $folder = saveFileSource($request->file('blog_image'));

        TempFile::create([
            'folder' => $folder['folder'],
            'filename' => $folder['fileName'],
        ]);

        return response($folder['folder'], 200)->withHeaders([
            'Content-Type' => 'application/json',
        ]);
    }

    public function upload_image_ck(Request $request)
    {
        $validator = Validator::make($request->allFiles(), ['upload' => self::IMAGE_RULES]);
        if ($validator->fails()) {
            return response()->json(['uploaded' => 0, 'error' => ['message' => $validator->errors()->first()]], 422);
        }

        $file = saveImagesCK($request->file('upload'));

        return response()->json(['fileName' => $file['fileName'], 'uploaded' => 1, 'url' => $file['url']]);
    }

    public function revert(Request $request)
    {
        $tempFile = TempFile::where('folder', $request->getContent())->first();
        if ($tempFile) {
            removeFileSource($request->getContent(), false);
            $tempFile->delete();
            return response('Success delete', 200);
        }
        return response('Failed delete', 500);
    }

    public function destroyContent(Request $request)
    {
        if ($request->target === 'blog') {
            $blog = Blog::findOrFail($request->id);
            if ($blog->blog_image) {
                removeFileSource(getFolderForDestroyFile($blog->blog_image), true);
            }
            $blog->blog_image = null;
            $blog->save();
        }

        return response('Success delete', 200);
    }
}
