<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExhibitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('price')) {
            $this->merge([
                'price' => $this->normalizePrice($this->input('price')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpeg,png', 'extensions:jpeg,png'],
            'name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'categories' => ['required', 'array'],
            'categories.*' => ['exists:categories,id'],
            'condition' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
        ];
    }

    private function normalizePrice(mixed $price): mixed
    {
        if (! is_string($price)) {
            return $price;
        }

        $price = mb_convert_kana($price, 'n', 'UTF-8');

        return str_replace([',', '¥', '￥', ' ', '　'], '', $price);
    }
}
