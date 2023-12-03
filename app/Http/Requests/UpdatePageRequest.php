<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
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
            'title' => 'required|unique:pages,title,' . $this->page->id . ',id|max:50|min:2',
            'slug' => 'required|unique:pages,slug,' . $this->page->id . ',id|max:50|min:2',
            'content' => 'required|min:100',
        ];
    }
}
