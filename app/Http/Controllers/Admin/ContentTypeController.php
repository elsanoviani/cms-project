<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContentTypeController extends Controller
{
    public function index()
    {
        return ContentType::with('fields')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'slug' => 'nullable|string|unique:content_types,slug',
            'permalink' => 'nullable|string',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $ct = ContentType::create($data);
        return response()->json($ct, 201);
    }

    public function show(ContentType $contentType)
    {
        return $contentType->load('fields');
    }

    public function edit(ContentType $contentType)
    {
        return view('admin.content-types.edit', compact('contentType'));
    }

    public function update(Request $request, ContentType $contentType)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'slug' => 'sometimes|string|unique:content_types,slug,'.$contentType->id,
            'permalink' => 'nullable|string',
        ]);
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $contentType->update($data);
        return $contentType->refresh()->load('fields');
    }

    public function destroy(ContentType $contentType)
    {
        $contentType->delete();
        return response()->noContent();
    }
}
