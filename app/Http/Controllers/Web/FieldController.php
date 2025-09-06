<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContentType;
use App\Models\Field;

class FieldController extends Controller
{
    public function store(Request $request, ContentType $content_type)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'key'  => 'required|string',
            'type' => 'required|string|in:string,text,markdown,number,boolean,datetime,relation',
            'required' => 'nullable|boolean',
            'settings' => 'nullable|array',
        ]);

        $data['required'] = $request->has('required');
        $content_type->fields()->create($data);

        return redirect()->back()->with('success','Field ditambahkan.');
    }

    public function destroy(ContentType $content_type, Field $field)
    {
        if ($field->content_type_id !== $content_type->id) abort(404);
        $field->delete();
        return redirect()->back()->with('success','Field dihapus.');
    }
}
