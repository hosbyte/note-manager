<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    // فیلدهایی که می‌تونن با create() پر بشن
    protected $fillable = ['title' , 'content'];
}
