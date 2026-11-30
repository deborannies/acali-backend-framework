<?php

namespace App\Http\Requests;

use App\Models\Project;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {

        $project = $this->route('project');

        return $this->user() !== null && $project && $this->user()->can('create', [\App\Models\Activity::class, $project]);
    }

    public function rules(): array
    {

        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category' => ['required', Rule::in(['Modelagem', 'Fundamentação', 'Documentação', 'Desenvolvimento'])],
            'description' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['required', 'date'],
            'assigned_to' => [
                'required',
                'integer',
                'exists:users,id',
                function (string $attribute, mixed $value, Closure $fail) use ($project): void {
                    $isMember = $project->members()->where('users.id', $value)->exists();
                    if (! $isMember) {
                        $fail('O estudante selecionado deve estar vinculado à equipe deste projeto.');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título da atividade',
            'category' => 'categoria',
            'description' => 'descrição da atividade',
            'deadline' => 'prazo de entrega',
            'assigned_to' => 'estudante responsável',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Informe o :attribute.',
            'title.min' => 'O :attribute deve ter pelo menos :min caracteres.',
            'category.required' => 'Selecione uma :attribute válida.',
            'deadline.required' => 'Defina o :attribute da atividade.',
            'assigned_to.required' => 'Selecione o :attribute pela tarefa.',
        ];
    }
}
