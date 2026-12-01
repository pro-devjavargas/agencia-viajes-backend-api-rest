<?php

namespace App\Models\DniType;

use Illuminate\Database\Eloquent\Model;

class DniType extends Model
{
    protected $fillable = [
        'name',
        'iso',
    ];
}
