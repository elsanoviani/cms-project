<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;
    protected $fillable = ['content_type_id','name','key','type','required','settings'];

    public function contentType(){ 
        return $this->belongsTo(\App\Models\ContentType::class);
    }

}
