<?php

namespace App\Http\Requests;

use App\Models\Car;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Car::class) ?? false;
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
            'required' => '必須の項目です',
            'string' => '文字列で入力してください',
            'max' => ':max文字以内で入力してください',
            'integer' => '整数で入力してください',
            'year.min' => ':min年以降で入力してください',
            'year.max' => ':max年以前で入力してください',
            'price.min' => '0以上の数で入力してください',
            'mileage.min' => '0以上の数で入力してください',
            'images.*.image' => '画像ファイルを選んでください',
            'images.*.mimes' => ':values形式の画像を選んでください',
            'images.*.max' => '画像は:maxキロバイト以内にしてください',
        ];
    }
}
