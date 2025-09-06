<?php

namespace App\Http\Controllers;

use App\Models\ContentType;
use App\Models\Entry;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    public function list(Request $request, $typeSlug)
    {
        $ct = ContentType::where('slug',$typeSlug)->firstOrFail();

        $q = Entry::where('content_type_id',$ct->id)
                ->where('status','published');

        // filter sederhana
        if ($request->has('q')) {
            $q->where('data->title','like','%'.$request->query('q').'%');
        }

        // sorting
        $sort = $request->query('sort','-publish_at'); // default desc
        if ($sort === 'publish_at') $q->orderBy('publish_at','asc');
        else $q->orderBy('publish_at','desc');

        $res = $q->paginate($request->query('per_page', 10));

        // cache-friendly headers
        return response()->json($res)
            ->header('Cache-Control','public, max-age=60');
    }

    public function detail($typeSlug, $slug)
    {
        $ct = ContentType::where('slug',$typeSlug)->firstOrFail();
        $entry = Entry::where('content_type_id',$ct->id)
                      ->where('slug',$slug)
                      ->where('status','published')
                      ->firstOrFail();

        return response()->json($entry)
            ->header('Cache-Control','public, max-age=120');
    }
}
