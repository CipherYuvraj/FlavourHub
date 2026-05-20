<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('recipe'));
    }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'description'  => 'required|string|max:2000',
            'ingredients'  => 'required|array|min:2',
            'ingredients.*'=> 'required|string|max:200',
            'instructions' => 'required|array|min:2',
            'instructions.*'=> 'required|string|max:1000',
            'cooking_time' => 'required|integer|min:1|max:480',
            'difficulty'   => 'required|in:Easy,Medium,Hard',
            'cuisine_type' => 'required|string|max:100',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];
    }
}
