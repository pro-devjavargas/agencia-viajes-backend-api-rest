<?php

namespace App\Http\Requests\Api\Visitor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VisitorFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone_number_operator_id' => ['required', 'exists:phone_number_operators,id'],
            'agent_id'                 => $this->agent_text === false ? ['required', 'exists:agents,id'] : '',
            'name'                     => ['required', 'max:50'],
            'email'                    => ['required', 'max:50', 'email'],
            'phone_number'             => ['required', 'min:7', 'max:7'],
            'agent_name'               => $this->agent_text ? ['required', 'max:50'] : '',
            'ship_values_id.*'         => !empty($this->ship_values_id) ? ['exists:ship_values,id'] : '',
        ];
    }
}
