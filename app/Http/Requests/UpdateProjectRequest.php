<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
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
            "name" => "required|unique:projects,name,".$this->project->id.",id|min:2|max:150|string",
            "image" => "required|max:500|image",
            "description" => "required",
            "is_private" => "sometimes",
            "github_url" => "required|url|active_url",
            "demo_url" => "required|url|active_url",
        ];
    }
}
