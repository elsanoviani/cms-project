<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContentType;
use App\Models\Entry;
use Illuminate\Support\Str;

class EntryController extends Controller
{
    public function index(ContentType $content_type)
    {
        $entries = $content_type->entries()->orderByDesc('created_at')->paginate(10);
        return view('admin.entries.index', compact('content_type','entries'));
    }

    public function create(ContentType $content_type)
    {
        $fields = $content_type->fields()->orderBy('id')->get();
        return view('admin.entries.create', compact('content_type','fields'));
    }

    public function store(Request $request, ContentType $content_type)
    {
        // Build dynamic data based on fields
        $dataArr = [];
        foreach ($content_type->fields as $f) {
            $k = $f->key;
            $val = $request->input($k);
            if ($f->type === 'boolean') $val = $request->has($k);
            $dataArr[$k] = $val;
        }

        $slug = $request->input('slug') ?: Str::slug($dataArr['title'] ?? Str::random(8));
        $entry = Entry::create([
            'content_type_id' => $content_type->id,
            'slug'            => $slug,
            'status'          => $request->input('status','draft'),
            'publish_at'      => $request->input('publish_at'),
            'data'            => $dataArr,
            'created_by'      => auth()->id(),
            'updated_by'      => auth()->id(),
        ]);

        // version
        $entry->versions()->create([
            'data' => $entry->data,
            'user_id' => auth()->id(),
            'summary' => 'Created'
        ]);

        return redirect()->route('admin.content-types.entries.index', $content_type->id)
            ->with('success','Entry dibuat.');
    }

    public function edit(ContentType $content_type, Entry $entry)
    {
        if ($entry->content_type_id !== $content_type->id) abort(404);
        $fields = $content_type->fields;
        return view('admin.entries.edit', compact('content_type','entry','fields'));
    }

    public function update(Request $request, ContentType $content_type, Entry $entry)
    {
        if ($entry->content_type_id !== $content_type->id) abort(404);

        $data = $entry->data ?? [];
        foreach ($content_type->fields as $f) {
            $k = $f->key;
            $val = $request->input($k);
            if ($f->type === 'boolean') $val = $request->has($k);
            $data[$k] = $val;
        }

        $entry->data = $data;
        $entry->slug = $request->input('slug') ?: $entry->slug;
        $entry->status = $request->input('status', $entry->status);
        $entry->publish_at = $request->input('publish_at');
        $entry->updated_by = auth()->id();
        $entry->save();

        // version
        $entry->versions()->create([
            'data' => $entry->data,
            'user_id' => auth()->id(),
            'summary' => 'Updated'
        ]);

        return redirect()->back()->with('success','Entry diperbarui.');
    }

    public function destroy(ContentType $content_type, Entry $entry)
    {
        if ($entry->content_type_id !== $content_type->id) abort(404);
        $entry->delete();
        return redirect()->back()->with('success','Entry dihapus.');
    }
}
