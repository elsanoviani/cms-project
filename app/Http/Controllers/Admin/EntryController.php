<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentType;
use App\Models\Entry;
use App\Models\EntryVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EntryController extends Controller
{
    public function index(Request $request, ContentType $contentType)
    {
        $q = Entry::where('content_type_id', $contentType->id);
        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }
        $entries = $q->orderByDesc('created_at')->paginate(20);

        return view('entries.index', compact('contentType', 'entries'));
    }

    public function create(ContentType $contentType)
    {
        $fields = $contentType->fields ?? []; // asumsi ada relasi fields
        return view('entries.create', compact('contentType', 'fields'));
    }

    public function store(Request $request, ContentType $contentType)
    {
        $data = $request->validate([
            'slug'       => ['nullable','string',
                Rule::unique('entries','slug')->where('content_type_id',$contentType->id)],
            'status'     => ['nullable','string', Rule::in(['draft','published','scheduled'])],
            'publish_at' => 'nullable|date',
            'data'       => 'required|array',
        ]);

        $data['slug']   = $data['slug'] ?? Str::slug($data['data']['title'] ?? Str::random(8));
        $data['status'] = $data['status'] ?? 'draft';

        $entry = Entry::create([
            'content_type_id' => $contentType->id,
            'slug'            => $data['slug'],
            'status'          => $data['status'],
            'publish_at'      => $data['publish_at'] ?? null,
            'data'            => $data['data'],
            'created_by'      => $request->user()->id ?? null,
            'updated_by'      => $request->user()->id ?? null,
        ]);

        EntryVersion::create([
            'entry_id' => $entry->id,
            'data'     => $entry->data,
            'user_id'  => $request->user()->id ?? null,
            'summary'  => 'Created',
        ]);

        return redirect()->route('admin.content-types.entries.index', $contentType->id)
                         ->with('success', 'Entry berhasil dibuat');
    }

    public function edit(ContentType $contentType, Entry $entry)
    {
        abort_unless($entry->content_type_id === $contentType->id, 404);
        $fields = $contentType->fields ?? [];
        return view('entries.edit', compact('contentType', 'entry', 'fields'));
    }

    public function update(Request $request, ContentType $contentType, Entry $entry)
    {
        abort_unless($entry->content_type_id === $contentType->id, 404);

        $data = $request->validate([
            'slug'       => ['sometimes','string',
                Rule::unique('entries','slug')->ignore($entry->id)->where('content_type_id',$contentType->id)],
            'status'     => ['sometimes','string', Rule::in(['draft','published','scheduled'])],
            'publish_at' => 'nullable|date',
            'data'       => 'sometimes|array',
        ]);

        // Simpan versi sebelum update
        EntryVersion::create([
            'entry_id' => $entry->id,
            'data'     => $entry->data,
            'user_id'  => $request->user()->id ?? null,
            'summary'  => 'Before update',
        ]);

        $entry->update(array_merge($data, [
            'updated_by' => $request->user()->id ?? null,
        ]));

        return redirect()->route('admin.content-types.entries.index', $contentType->id)
                         ->with('success', 'Entry berhasil diupdate');
    }

    public function destroy(ContentType $contentType, Entry $entry)
    {
        abort_unless($entry->content_type_id === $contentType->id, 404);
        $entry->delete();
        return redirect()->route('admin.content-types.entries.index', $contentType->id)
                         ->with('success', 'Entry berhasil dihapus');
    }

    public function rollback(ContentType $contentType, Entry $entry, EntryVersion $version)
    {
        abort_unless($entry->content_type_id === $contentType->id, 404);
        abort_unless($version->entry_id === $entry->id, 404);

        $entry->update([
            'data'   => $version->data,
            'status' => 'draft',
            'updated_by' => request()->user()->id ?? null,
        ]);

        EntryVersion::create([
            'entry_id' => $entry->id,
            'data'     => $entry->data,
            'user_id'  => request()->user()->id ?? null,
            'summary'  => 'Rollback to version '.$version->id,
        ]);

        return redirect()->route('admin.content-types.entries.index', $contentType->id)
                         ->with('success', 'Entry berhasil rollback');
    }
}
