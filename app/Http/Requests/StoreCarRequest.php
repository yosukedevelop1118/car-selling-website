<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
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
            'maker_id' => ['required', 'integer', 'exists:makers,id'],
            'model_id' => ['required', 'integer', 'exists:models,id'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . now()->year],
            'car_type_id' => ['required', 'integer', 'exists:car_types,id'],
            'price' => ['required', 'integer', 'min:0'],
            'vin' => ['required', 'string', 'max:255'],
            'mileage' => ['required', 'integer', 'min:0'],
            'fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'features' => ['nullable', 'array'],
            'features.*' => ['boolean'],
            'published' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.string' => 'タイトルは文字列で入力してください',
            'title.max' => 'タイトルは255文字以内で入力してください',
            'body.required' => '内容は必須です',
            'body.string' => '内容は文字列で入力してください',
        ];
    }
}
