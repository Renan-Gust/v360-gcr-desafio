@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Formulário de Nova Despesa -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Adicionar Nova Despesa</h3>
                <form action="{{ route('expenses.store') }}" method="POST"
                    class="mt-5 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    @csrf
                    <div class="sm:col-span-2">
                        <label for="merchant_cnpj" class="block text-sm font-medium text-gray-700">CNPJ do
                            Estabelecimento</label>
                        <input type="text" name="merchant_cnpj" id="merchant_cnpj"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2 border"
                            placeholder="00.000.000/0001-00">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="amount" class="block text-sm font-medium text-gray-700">Valor (R$)</label>
                        <input type="text" name="amount_display" id="amount_display"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2 border"
                            placeholder="0,00">
                        <input type="hidden" name="amount" id="amount">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="expense_date" class="block text-sm font-medium text-gray-700">Data</label>
                        <input type="date" name="expense_date" id="expense_date"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2 border">
                    </div>
                    <div class="sm:col-span-6">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Registrar Despesa
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabela de Despesas -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Despesas da Empresa</h3>
                <div class="mt-8 flex flex-col">
                    <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col"
                                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                                Data</th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Usuário
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Estabelecimento
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Valor
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status
                                            </th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">Detalhes</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach ($expenses as $expense)
                                            <tr>
                                                <td
                                                    class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                    {{ $expense->user->name }}</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                    {{ $expense->merchant_cnpj }}</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">R$
                                                    {{ number_format($expense->amount, 2, ',', '.') }}</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm font-bold">
                                                    @if ($expense->status === 'approved')
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aprovado</span>
                                                    @elseif($expense->status === 'flagged')
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Sinalizado
                                                            (Risco)
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pendente</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-4 text-sm text-gray-500">
                                                    @if ($expense->status === 'flagged')
                                                        <div class="text-xs text-red-600">
                                                            <strong>Logs de Auditoria:</strong>
                                                            <ul class="list-disc ml-4 mt-1">
                                                                @foreach ($expense->auditLogs as $log)
                                                                    <li>
                                                                        <span class="font-bold">
                                                                            [{{ mb_strtoupper($log->severity) }}]
                                                                        </span>
                                                                        {{ $log->message }}
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Máscara simples para CNPJ
        const cnpjInput = document.getElementById('merchant_cnpj');
        cnpjInput?.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 14) value = value.slice(0, 14);

            value = value.replace(/^(\d{2})(\d)/, '$1.$2');
            value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
            value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
            value = value.replace(/(\d{4})(\d)/, '$1-$2');

            e.target.value = value;
        });

        // Máscara para Moeda (R$)
        const amountDisplay = document.getElementById('amount_display');
        const amountHidden = document.getElementById('amount');

        amountDisplay?.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '');
            value = (value / 100).toFixed(2) + '';
            value = value.replace(".", ",");
            value = value.replace(/(\d)(\d{3}),/g, "$1.$2,");

            e.target.value = value;

            // Atualiza o input hidden para o Laravel (usando ponto)
            amountHidden.value = (e.target.value.replace(/\./g, '').replace(',', '.'));
        });
    </script>
@endsection
