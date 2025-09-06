<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentType extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','permalink'];

    public function fields(){ 
        return $this->hasMany(\App\Models\Field::class); 
    }
    public function entries(){ 
        return $this->hasMany(\App\Models\Entry::class); 
    }
}
