<?php

namespace App\Http\Resources\Backend\Visitor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                       => $this->id,
            'phone_number_operator_id' => $this->phone_number_operator_id,
            'agent'                    => $this->agent->name ?? null,
            'name'                     => $this->name,
            'phone_number'             => "{$this->phone_number_operator->code}-{$this->phone_number}",
            'whatsapp'                 => "{$this->phone_number_operator->foreign_code}{$this->phone_number}",
            'email'                    => $this->email,
            'agent_name'               => $this->agent_name,
            'assist_confirmation'      => $this->assist_confirmation,
            'ship_values'              => $this->ship_values()->select('title')->get()->map(function($shipValue)
                {
                    return $shipValue->title;
                }),
            'created_at'               => fechaFormatoLatinoamericano($this->created_at),
        ];
    }
}
