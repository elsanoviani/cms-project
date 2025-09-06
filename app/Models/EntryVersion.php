<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntryVersion extends Model
{
    use HasFactory;

    protected $casts = ['data' => 'array'];

    protected $fillable = ['entry_id','data','user_id','summary'];

    public function entry(){ return $this->belongsTo(\App\Models\Entry::class); }

}
