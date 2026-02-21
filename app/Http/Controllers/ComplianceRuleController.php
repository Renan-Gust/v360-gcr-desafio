<?php

namespace App\Http\Controllers;

use App\Models\ComplianceRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplianceRuleController extends Controller
{
    /**
     * Exibe a lista de regras de compliance.
     */
    public function index()
    {
        $user = Auth::user();
        $rules = ComplianceRule::where('company_id', $user->company_id)->get();

        return view('rules.index', compact('rules'));
    }

    /**
     * Atualiza uma regra de compliance.
     */
    public function update(Request $request, ComplianceRule $rule)
    {
        // Verificação multi-tenant
        if ($rule->company_id !== Auth::user()->company_id) {
            abort(403);
        }

        $data = [
            'is_active' => $request->has('is_active'),
        ];

        if ($rule->rule_type === 'max_value') {
            $data['threshold'] = $request->input('threshold', $rule->threshold);
        }

        if ($rule->rule_type === 'forbidden_day' || $rule->rule_type === 'forbidden_days') {
            // Salva como array (será convertido pelo cast no model)
            $data['forbidden_days'] = $request->input('forbidden_days', []);
        }

        $rule->update($data);

        return redirect()->route('rules.index')->with('success', 'Regra atualizada com sucesso.');
    }
}
