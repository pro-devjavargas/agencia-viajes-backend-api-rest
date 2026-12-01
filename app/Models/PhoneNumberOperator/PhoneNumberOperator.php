<?php

namespace App\Models\PhoneNumberOperator;

use Illuminate\Database\Eloquent\Model;
use App\Models\Agent\Agent;
use App\Models\Visitor\Visitor;

class PhoneNumberOperator extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }
}
