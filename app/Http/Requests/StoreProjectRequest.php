<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{

    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isProfessor();
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && str_word_count(trim($value)) < 2) {
                        $fail('O :attribute deve conter pelo menos duas palavras descritivas.');
                    }
                },
            ],
            'description' => ['required', 'string', 'min:15', 'max:3000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título do projeto',
            'description' => 'resumo do projeto',
            'start_date' => 'data de início',
            'end_date' => 'previsão de término',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Informe o :attribute para registrar a pesquisa.',
            'title.min' => 'O :attribute deve ter no mínimo :min caracteres.',
            'description.required' => 'O :attribute é obrigatório para contextualizar os orientandos.',
            'description.min' => 'O :attribute deve ter pelo menos :min caracteres.',
            'end_date.after_or_equal' => 'A :attribute deve ser igual ou posterior à data de início.',
        ];
    }
}
