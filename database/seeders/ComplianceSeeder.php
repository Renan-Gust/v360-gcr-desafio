<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;
use App\Models\Expense;
use App\Models\ComplianceRule;
use App\Services\ExpenseValidationService;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ComplianceSeeder extends Seeder
{
    /**
     * Semeia o banco de dados com dados de GRC (Brasil). Idempotente.
     */
    public function run(): void
    {
        $validationService = app(ExpenseValidationService::class);

        // 1. Criar Empresa
        $company = Company::updateOrCreate(
            ['cnpj' => '12.345.678/0001-90'],
            ['name' => 'V360 Finanças BR']
        );

        // 2. Criar Usuários
        $admin = User::updateOrCreate(
            ['email' => 'admin@v360.com'],
            [
                'company_id' => $company->id,
                'name' => 'Renan Gestor',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $employee = User::updateOrCreate(
            ['email' => 'john@v360.com'],
            [
                'company_id' => $company->id,
                'name' => 'João Desenvolvedor',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // 3. Regras de Compliance (pt-BR)
        ComplianceRule::updateOrCreate(
            ['company_id' => $company->id, 'rule_type' => 'max_value'],
            ['threshold' => 1000.00, 'is_active' => true]
        );

        ComplianceRule::updateOrCreate(
            ['company_id' => $company->id, 'rule_type' => 'forbidden_day'],
            ['forbidden_days' => [0, 6], 'is_active' => true]
        );

        ComplianceRule::updateOrCreate(
            ['company_id' => $company->id, 'rule_type' => 'duplicate_check'],
            ['is_active' => true]
        );

        // 4. Limpar despesas antigas para evitar duplicidade no re-seed se necessário 
        // ou apenas ignorar as que já existem. Para o objetivo do seeder manual, vamos limpar despesas de teste.
        Expense::where('company_id', $company->id)->delete();

        // Despesa Limpa
        $e1 = Expense::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'amount' => 150.00,
            'merchant_cnpj' => '11.222.333/0001-44',
            'expense_date' => Carbon::now()->startOfWeek()->addDays(2)->format('Y-m-d'), // Quarta
            'status' => 'approved',
        ]);

        // Sinalizada: Valor Alto (Regra: 1000.00)
        $e2 = Expense::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'amount' => 1500.00,
            'merchant_cnpj' => '55.666.777/0001-88',
            'expense_date' => Carbon::now()->format('Y-m-d'),
            'status' => 'pending',
        ]);
        $validationService->validate($e2);

        // Sinalizada: Dia Proibido
        // Calculamos um dia proibido (baseado na regra [0,6])
        $date = Carbon::now()->next(Carbon::SATURDAY);
        $e3 = Expense::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'amount' => 80.00,
            'merchant_cnpj' => '99.888.777/0001-22',
            'expense_date' => $date->format('Y-m-d'),
            'status' => 'pending',
        ]);
        $validationService->validate($e3);

        // Sinalizada: Duplicada
        $e4 = Expense::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'amount' => 150.00,
            'merchant_cnpj' => '11.222.333/0001-44',
            'expense_date' => $e1->expense_date,
            'status' => 'pending',
        ]);
        $validationService->validate($e4);
    }
}
