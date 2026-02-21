<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ComplianceRule;
use App\Models\AuditLog;
use Carbon\Carbon;

class ExpenseValidationService
{
    /**
     * Valida uma despesa contra as regras de compliance ativas da empresa.
     */
    public function validate(Expense $expense): void
    {
        $rules = ComplianceRule::where('company_id', $expense->company_id)
            ->where('is_active', true)
            ->get();

        foreach ($rules as $rule) {
            $this->applyRule($expense, $rule);
        }
    }

    /**
     * Aplica uma regra de compliance específica.
     */
    protected function applyRule(Expense $expense, ComplianceRule $rule): void
    {
        switch ($rule->rule_type) {
            case 'max_value':
                $this->checkMaxValue($expense, $rule);
                break;
            case 'forbidden_day':
            case 'forbidden_days':
                $this->checkForbiddenDays($expense, $rule);
                break;
            case 'duplicate_check':
                $this->checkDuplicate($expense, $rule);
                break;
        }
    }

    /**
     * Regra 1: Valor Máximo.
     */
    protected function checkMaxValue(Expense $expense, ComplianceRule $rule): void
    {
        if ($expense->amount > $rule->threshold) {
            $this->flagExpense(
                $expense,
                "Valor da despesa (R$ " . number_format($expense->amount, 2, ',', '.') . ") excede o limite de R$ " . number_format($rule->threshold, 2, ',', '.') . ".",
                'medium'
            );
        }
    }

    /**
     * Regra 2: Dias Proibidos.
     */
    protected function checkForbiddenDays(Expense $expense, ComplianceRule $rule): void
    {
        $date = Carbon::parse($expense->expense_date);
        $dayOfWeek = $date->dayOfWeek; // 0 (Sun) to 6 (Sat)

        // Padrão: Sábado (6) e Domingo (0)
        $forbiddenDays = $rule->forbidden_days ?? [0, 6];

        // Se vier como string do banco (caso o cast falhe ou não seja usado json)
        if (is_string($forbiddenDays)) {
            $forbiddenDays = explode(',', $forbiddenDays);
        }

        if (in_array((string)$dayOfWeek, array_map('strval', $forbiddenDays))) {
            $daysMap = [
                0 => 'Domingo',
                1 => 'Segunda-feira',
                2 => 'Terça-feira',
                3 => 'Quarta-feira',
                4 => 'Quinta-feira',
                5 => 'Sexta-feira',
                6 => 'Sábado',
            ];
            $dayName = $daysMap[$dayOfWeek];
            $this->flagExpense($expense, "Despesa realizada em um dia proibido ({$dayName}).", 'low');
        }
    }

    /**
     * Regra 3: Verificação de Duplicidade.
     */
    protected function checkDuplicate(Expense $expense, ComplianceRule $rule): void
    {
        $isDuplicate = Expense::where('company_id', $expense->company_id)
            ->where('id', '!=', $expense->id)
            ->where('merchant_cnpj', $expense->merchant_cnpj)
            ->where('amount', $expense->amount)
            ->where('expense_date', $expense->expense_date)
            ->exists();

        if ($isDuplicate) {
            $this->flagExpense($expense, "Despesa duplicada detectada (Mesmo CNPJ, Valor e Data).", 'high');
        }
    }

    /**
     * Sinaliza a despesa e registra no log de auditoria.
     */
    protected function flagExpense(Expense $expense, string $reason, string $severity): void
    {
        $severityLabel = [
            'low' => 'Baixa',
            'medium' => 'Média',
            'high' => 'Alta',
        ];

        $expense->update([
            'status' => 'flagged',
            'risk_reason' => $expense->risk_reason ? $expense->risk_reason . " | " . $reason : $reason,
        ]);

        AuditLog::create([
            'expense_id' => $expense->id,
            'message' => $reason,
            'severity' => $severityLabel[$severity] ?? $severity,
        ]);

        // O usuário pediu especificamente: "armazenar as justificativas em Português"
        // Então as mensagens já estão em PT. A severidade 'low', 'medium', 'high' vou manter no banco como EN 
        // mas as mensagens são PT.
    }
}
