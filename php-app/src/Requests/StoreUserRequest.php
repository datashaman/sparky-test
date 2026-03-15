<?php

namespace App\Requests;

class StoreUserRequest extends FormRequest
{
    /**
     * Validation rules for creating a new user.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'name'  => 'required',
            'email' => 'required|email',
        ];
    }
}
