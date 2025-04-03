<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    public $fillable = ['rate', 'id_blog', 'id_user', 'created_at'];
    public $timestamps = true;
}
