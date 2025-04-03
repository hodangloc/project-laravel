<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table = "countries";
    protected $fillable = ['name'];
    public $timestamps = true;

    public function users()
    {
        return $this->hasMany(User::class, 'id_country');
    }
}
