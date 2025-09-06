<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    use HasFactory;

    protected $casts = [
        'data' => 'array',
        'publish_at' => 'datetime',
    ];

    protected $fillable = [
        'content_type_id',
        'slug',
        'status',
        'publish_at',
        'data',
        'created_by',
        'updated_by',
    ];

    public function contentType()
    {
        return $this->belongsTo(ContentType::class);
    }

    public function versions()
    {
        return $this->hasMany(EntryVersion::class);
    }
}
