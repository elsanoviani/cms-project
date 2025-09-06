<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '-' . time() 
                    . '.' . $file->getClientOriginalExtension();

        // simpan di folder 'uploads' di storage/app/public
        $path = $file->storeAs('uploads', $filename, 'public');

        // URL publik
        $url = Storage::url($path);

        return response()->json([
            'url' => $url,
            'path' => $path,
            'filename' => $filename,
        ]);
    }
}
