<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCVRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->checkRole("create_cvs");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
        'about' => 'required|min:10|max:1000|string',
        'job_title'  => 'required|min:5|max:100|string',
        'name'  => 'required|min:5|max:100|unique:c_v_s,name|string',
        'user_name'  => 'required|min:5|max:100|string',
        'photo'  => 'required|file|max:2000|image',
        'email'  => 'required|email|min:5|max:100',
        'address'  => 'nullable|string|min:10|max:100',
        'phone'  => 'nullable|string|min:10|max:11',
        'website'  => 'nullable|url',
        'is_marraied'  => 'nullable',
        'have_car'  => 'nullable',
        'have_driving_licence'  => 'nullable',
        'twitter'  => 'nullable|url|active_url',
        'facebook'  => 'nullable|url|active_url',
        'linkedin'  => 'nullable|url|active_url',
        'github' => 'nullable|url|active_url',
        'stackoverflow'  => 'nullable|url|active_url',
        'whatsapp'  => 'nullable|url|active_url',
        ];
    }
}
