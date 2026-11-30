<?php

namespace App\Http\Requests;

use App\Models\Activity;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {

        $activity = $this->route('activity');

        return $this->user() !== null && $activity && $this->user()->can('submit', $activity);
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,zip,png,jpg,jpeg',
                'max:10240',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'file' => 'arquivo da entrega',
            'notes' => 'observações da entrega',
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Selecione um :attribute para submeter.',
            'file.file' => 'O :attribute enviado não é válido.',
            'file.mimes' => 'O :attribute deve estar em um dos formatos aceitos: PDF, DOC, DOCX, ZIP, PNG ou JPG.',
            'file.max' => 'O :attribute não pode ultrapassar o limite máximo de 10 MB.',
        ];
    }
}
