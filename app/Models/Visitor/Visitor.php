<?php

namespace App\Models\Visitor;

use Illuminate\Database\Eloquent\Model;
use App\Models\CurrentEvent\CurrentEvent;
use App\Models\PhoneNumberOperator\PhoneNumberOperator;
use App\Models\Agent\Agent;
use App\Models\DniType\DniType;
use App\Models\ShipValue\ShipValue;

class Visitor extends Model
{
    protected $fillable = [
        'current_event_id',
        'phone_number_operator_id',
        'agent_id',
        'dni_type_id',
        'name',
        'phone_number',
        'email',
        'dni',
        'agent_name',
        'code',
        'confirmation',
        'assist_confirmation',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords($value);
    }

    public function setAgentNameAttribute($value)
    {
        $this->attributes['agent_name'] = ucwords($value);
    }

    public function current_event()
    {
        return $this->belongsTo(CurrentEvent::class);
    }

    public function phone_number_operator()
    {
        return $this->belongsTo(PhoneNumberOperator::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function dni_type()
    {
        return $this->belongsTo(DniType::class);
    }

    public function ship_values()
    {
        return $this->belongsToMany(ShipValue::class)->withPivot(
            'id',
            'ship_value_id',
            'visitor_id',
        );
    }
}
