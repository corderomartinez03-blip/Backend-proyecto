<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'catalogodemateriales';
    protected $primaryKey = 'id_material';
    public $timestamps = false;
    protected $guarded = [];
}