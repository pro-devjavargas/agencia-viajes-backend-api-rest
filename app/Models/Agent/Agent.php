<?php

namespace App\Models\Agent;

use Illuminate\Database\Eloquent\Model;
use App\Models\PhoneNumberOperator\PhoneNumberOperator;
use App\Models\DniType\DniType;
use App\Models\Visitor\Visitor;

class Agent extends Model
{
    protected $fillable = [
        'phone_number_operator_id',
        'dni_type_id',
        'name',
        'email',
        'dni',
        'phone_number',
        'code',
        'key',
        'hidden',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords($value);
    }

    public function phone_number_operator()
    {
        return $this->belongsTo(PhoneNumberOperator::class);
    }

    public function dni_type()
    {
        return $this->belongsTo(DniType::class);
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }
}
