<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $dishId = $this->route('dish')?->id;

        return [
            'menu_section_id' => ['required', 'integer', 'exists:menu_sections,id'],
            'name' => [
                'required',
                'string',
                'min:2',   // MIN_LEN = 2
                'max:127', // STR_LEN = 127
                'regex:/^[\p{L}\d\s«»"\'().,-]+$/u',
                Rule::unique('dishes')
                    ->where('menu_section_id', $this->input('menu_section_id'))
                    ->ignore($dishId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'weight_g' => ['required', 'integer', 'between:10,5000'],
            'price' => ['required', 'numeric', 'between:1,100000'],
            'calories' => ['required', 'integer', 'between:0,5000'],
            'is_vegan' => ['boolean'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['integer', 'exists:ingredients,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'numeric' => 'Поле «:attribute» должно быть числом.',
            'exists' => 'Выбранный раздел меню не существует в базе данных.',
            'name.min' => 'Название блюда должно содержать не менее :min символов.',
            'name.max' => 'Название блюда не может превышать :max символов.',
            'name.regex' => 'Название содержит недопустимые символы.',
            'name.unique' => 'В этом разделе меню уже есть блюдо с таким названием.',
            'between' => 'Поле «:attribute» должно быть в диапазоне от :min до :max.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'menu_section_id' => 'Раздел меню',
            'name' => 'Название',
            'description' => 'Описание',
            'weight_g' => 'Вес (г)',
            'price' => 'Цена (₽)',
            'calories' => 'Калорийность (ккал)',
            'is_vegan' => 'Веганское блюдо',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_vegan' => $this->boolean('is_vegan'),
        ]);
    }
}
