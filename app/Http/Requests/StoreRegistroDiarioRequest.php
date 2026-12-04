<?php

namespace App\Http\Requests;

use App\Models\RegistroDiario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreRegistroDiarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(Auth::user()?->perfil, ['admin', 'professor']);
    }


    public function rules(): array
    {
        $alunoIdRules = ['required', 'exists:alunos,id'];
        $uniqueRegistro = Rule::unique('registro_diarios', 'aluno_id')
            ->where(fn($query) => $query->where('data', $this->input('data')));

        $registro = $this->route('registro');
        if ($registro instanceof RegistroDiario) {
            $uniqueRegistro->ignore($registro->id);
        }
        $alunoIdRules[] = $uniqueRegistro;

        return [
            'aluno_id' => $alunoIdRules,
            'data' => 'required|date_format:Y-m-d|before_or_equal:today',
            'observacao' => 'nullable|string|max:500',

            'alimentacao.colacao' => 'required|in:tudo,parte,rejeitou',
            'alimentacao.almoco' => 'required|in:tudo,parte,rejeitou',
            'alimentacao.lanche' => 'required|in:tudo,parte,rejeitou',
            'alimentacao.jantar' => 'required|in:tudo,parte,rejeitou',

            'liquidos.leite' => 'required|in:tudo,parte,rejeitou',
            'liquidos.suco' => 'required|in:tudo,parte,rejeitou',
            'liquidos.agua' => 'required|in:tudo,parte,rejeitou',

            'dormiu' => 'required|in:sim,nao',
            'sono_inicio_1' => 'exclude_unless:dormiu,sim|nullable|required_without_all:sono_inicio_2,sono_fim_2|required_with:sono_fim_1|date_format:H:i',
            'sono_fim_1' => 'exclude_unless:dormiu,sim|nullable|required_with:sono_inicio_1|date_format:H:i|after:sono_inicio_1',
            'sono_inicio_2' => 'exclude_unless:dormiu,sim|nullable|required_with:sono_fim_2|date_format:H:i',
            'sono_fim_2' => 'exclude_unless:dormiu,sim|nullable|required_with:sono_inicio_2|date_format:H:i|after:sono_inicio_2',

            'fraldas' => 'sometimes|array',
            'fraldas.*' => [
                'array:horario,xixi,coco,observacoes',
                function ($attribute, $value, $fail) {
                    if (!is_array($value)) {
                        return;
                    }

                    if (empty($value['xixi']) && empty($value['coco']) && blank($value['observacoes'] ?? null)) {
                        $indice = (int) str_replace('fraldas.', '', $attribute) + 1;
                        $fail("A troca de fralda {$indice} deve indicar xixi, cocô ou incluir uma observação.");
                    }
                },
            ],
            'fraldas.*.horario' => 'required|date_format:H:i',
            'fraldas.*.xixi' => 'required|boolean',
            'fraldas.*.coco' => 'required|boolean',
            'fraldas.*.observacoes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'alimentacao.colacao.required' => 'Informe a alimentação da colação.',
            'alimentacao.almoco.required' => 'Informe a alimentação do almoço.',
            'alimentacao.lanche.required' => 'Informe a alimentação do lanche.',
            'alimentacao.jantar.required' => 'Informe a alimentação do jantar.',
            'alimentacao.*.in' => 'Selecione uma opção válida para a alimentação.',
            'liquidos.leite.required' => 'Informe o consumo de leite.',
            'liquidos.suco.required' => 'Informe o consumo de suco.',
            'liquidos.agua.required' => 'Informe o consumo de água.',
            'liquidos.*.in' => 'Selecione uma opção válida para os líquidos.',
            'aluno_id.unique' => 'Já existe um registro diário para este aluno nessa data.',
            'observacao.max' => 'A observação geral não pode ter mais de 500 caracteres.',
            'data.required' => 'Informe a data do registro.',
            'data.date_format' => 'Informe uma data válida.',
            'data.before_or_equal' => 'A data do registro não pode ser futura.',
            'dormiu.required' => 'Informe se o aluno dormiu.',
            'dormiu.in' => 'Selecione uma opção válida para o sono.',
            'sono_inicio_1.required_without_all' => 'Informe pelo menos um período completo de sono.',
            'sono_inicio_1.required_with' => 'Informe o início do primeiro período de sono.',
            'sono_inicio_1.date_format' => 'Informe um horário válido para o início do primeiro período.',
            'sono_fim_1.required_with' => 'Informe o fim do primeiro período de sono.',
            'sono_fim_1.date_format' => 'Informe um horário válido para o fim do primeiro período.',
            'sono_fim_1.after' => 'O fim do primeiro período deve ser posterior ao início.',
            'sono_inicio_2.required_with' => 'Informe o início do segundo período de sono.',
            'sono_inicio_2.date_format' => 'Informe um horário válido para o início do segundo período.',
            'sono_fim_2.required_with' => 'Informe o fim do segundo período de sono.',
            'sono_fim_2.date_format' => 'Informe um horário válido para o fim do segundo período.',
            'sono_fim_2.after' => 'O fim do segundo período deve ser posterior ao início.',
            'fraldas.*.horario.required' => 'Informe o horário de cada troca de fralda.',
            'fraldas.*.horario.date_format' => 'Informe um horário válido para cada troca de fralda.',
            'fraldas.*.xixi.required' => 'Informe se houve xixi em cada troca.',
            'fraldas.*.xixi.boolean' => 'Selecione uma opção válida para xixi.',
            'fraldas.*.coco.required' => 'Informe se houve cocô em cada troca.',
            'fraldas.*.coco.boolean' => 'Selecione uma opção válida para cocô.',
            'fraldas.*.observacoes.max' => 'A observação da troca não pode ter mais de 500 caracteres.',
        ];
    }
}