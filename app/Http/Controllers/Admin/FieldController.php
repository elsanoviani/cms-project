<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentType;
use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function store(Request $request, ContentType $contentType)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'key'  => 'required|string',
            'type' => 'required|string|in:string,text,markdown,number,boolean,datetime,relation',
            'required' => 'boolean',
            'settings' => 'array'
        ]);

        $field = $contentType->fields()->create($data);
        return response()->json($field, 201);
    }

    public function destroy(ContentType $contentType, Field $field)
    {
        abort_unless($field->content_type_id === $contentType->id, 404);
        $field->delete();
        return response()->noContent();
    }
}
