<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $this->user() !== null && $project && $this->user()->can('update', $project);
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
            'status' => ['required', Rule::in(['active', 'finished'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título do projeto',
            'description' => 'resumo do projeto',
            'status' => 'status da pesquisa',
            'start_date' => 'data de início',
            'end_date' => 'previsão de término',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O :attribute não pode ficar em branco.',
            'description.required' => 'O :attribute é obrigatório.',
            'description.min' => 'O :attribute deve ter no mínimo :min caracteres.',
            'status.in' => 'O :attribute selecionado é inválido.',
            'end_date.after_or_equal' => 'A :attribute deve ser igual ou posterior à data de início.',
        ];
    }
}
