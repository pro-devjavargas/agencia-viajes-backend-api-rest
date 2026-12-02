<?php

namespace App\Models\ShipValue;

use Illuminate\Database\Eloquent\Model;
use App\Models\Visitor\Visitor;

class ShipValue extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'order',
    ];

    public function visitors()
    {
        return $this->belongsToMany(Visitor::class)->withPivot(
            'id',
            'ship_value_id',
            'visitor_id',
        );
    }
}
