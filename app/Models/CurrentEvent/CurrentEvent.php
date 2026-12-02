<?php

namespace App\Models\CurrentEvent;

use Illuminate\Database\Eloquent\Model;
use App\Models\Visitor\Visitor;

class CurrentEvent extends Model
{
    protected $fillable = [
        'top_label',
        'title',
        'objetive_message',
        'prime_description',
        'description',
        'text_date',
        'text_hour',
        'place',
        'url_map',
        'max_ppl',
        'current_ppl',
        'open_service',
        'close_message',
    ];

    public function visitors()
    {
        return $this->hasMany(DniType::class);
    }
}
