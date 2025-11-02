<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>['required','string','unique:categories,name',
            function ($attribute , $value ,$fail ){
                if(strtolower($value) == 'laravel'){
                    $fail( 'forbidden name');
                }
            }
        ],
            'parent_id'=>"nullable|integer|exists:categories,id",
            'image'=>"nullable|image",
            'description'=>"nullable|string",
            'status'=>"required|in:active,archieved"
        ];
    }
}
