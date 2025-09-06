<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContentType;
use Illuminate\Support\Str;

class ContentTypeController extends Controller
{
    public function index()
    {
        $cts = ContentType::withCount('entries')->orderBy('name')->paginate(15);
        return view('admin.content-types.index', compact('cts'));
    }

    public function create()
    {
        return view('admin.content-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'slug' => 'nullable|string|unique:content_types,slug',
            'permalink' => 'nullable|string',
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        ContentType::create($data);

        return redirect()->route('admin.content-types.index')->with('success','Content type dibuat.');
    }

    public function show(ContentType $contentType)
    {
        // gunakan show untuk menampilkan fields & entries link
        $contentType->load('fields');
        $entries = $contentType->entries()->orderByDesc('created_at')->paginate(10);
        return view('admin.content-types.show', compact('contentType','entries'));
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
        return redirect()->back()->with('success','Content type diupdate.');
    }

    public function destroy(ContentType $contentType)
    {
        $contentType->delete();
        return redirect()->route('admin.content-types.index')->with('success','Content type dihapus.');
    }
}
