<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:5'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required','unique:users,phone','myanmarPhoneNumber'],
            'image' => ['required','image,mimes:jpeg,png,jpg,'],
            'address_line' => ['min:5,required'],
            'city' => ['required'],
            'country' => ['required'],
            'township' => ['required'],
            'state' => ['required'],
            'postal_code' => ['required'],
            'gender' => ['required'],
            'role' => ['required'],
        ];
    }
}
