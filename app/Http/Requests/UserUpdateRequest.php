<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UserUpdateRequest extends FormRequest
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
//        return dd(Auth::id());
        return [
            'name' => ['required', 'string', 'min:1', 'max:5'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.Auth::id()],
//            'password' => ['required', 'string', 'min:8', 'confirmed'],
//            'phone' => ['required','min:5','max:12'],
//            'image' => ['image'],
//            'address' => ['required'],
//            'role' => ['required'],
        ];
    }
}
