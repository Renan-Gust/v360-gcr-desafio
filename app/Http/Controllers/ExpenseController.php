<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Services\ExpenseValidationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    protected $validationService;

    public function __construct(ExpenseValidationService $validationService)
    {
        $this->validationService = $validationService;
    }

    /**
     * Display a listing of the expenses.
     */
    public function index()
    {
        $user = Auth::user();
        $expenses = Expense::where('company_id', $user->company_id)
            ->with(['user', 'auditLogs'])
            ->latest()
            ->get();

        return view('expenses.index', compact('expenses'));
    }

    /**
     * Store a newly created expense in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'merchant_cnpj' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
        ]);

        $user = Auth::user();

        $expense = Expense::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'merchant_cnpj' => $validated['merchant_cnpj'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'status' => 'pending',
        ]);

        // Trigger validation logic
        $this->validationService->validate($expense);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded and validated.');
    }
}
