<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class InviteMemberRequest extends FormRequest
{
    public function authorize(): bool
    {

        $project = $this->route('project');

        return $this->user() !== null && $project && $this->user()->can('manageMembers', $project);
    }

    public function rules(): array
    {

        $project = $this->route('project');

        return [
            'email' => [
                'required',
                'email',
                'exists:users,email',
                function (string $attribute, mixed $value, Closure $fail) use ($project): void {
                    $user = User::where('email', $value)->first();
                    if (! $user) {
                        return;
                    }
                    if (! $user->isStudent()) {
                        $fail('Apenas usuários com perfil de estudante podem ser convidados como orientandos.');
                        return;
                    }
                    if ($project->members()->where('users.id', $user->id)->exists()) {
                        $fail('Este estudante já faz parte da equipe deste projeto.');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'e-mail institucional do estudante',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Informe o :attribute para enviar o convite.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.exists' => 'Nenhum estudante cadastrado foi encontrado com este e-mail.',
        ];
    }
}
