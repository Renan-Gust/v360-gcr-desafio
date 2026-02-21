@extends('layouts.app')

@section('content')
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 border-b pb-4 mb-6">Configurações de Compliance</h3>

            <div class="space-y-8">
                @foreach ($rules as $rule)
                    <div class="p-6 border rounded-xl bg-white shadow-sm hover:shadow-md transition-shadow">
                        <form action="{{ route('rules.update', $rule) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="flex items-center justify-between mb-4">
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-gray-900 uppercase">
                                        @if ($rule->rule_type === 'max_value')
                                            Limite de Valor
                                        @elseif($rule->rule_type === 'forbidden_day' || $rule->rule_type === 'forbidden_days')
                                            Dias Proibidos
                                        @elseif($rule->rule_type === 'duplicate_check')
                                            Verificação de Duplicidade
                                        @endif
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1">
                                        @if ($rule->rule_type === 'max_value')
                                            Sinaliza despesas que excedem um valor monetário específico.
                                        @elseif($rule->rule_type === 'forbidden_day' || $rule->rule_type === 'forbidden_days')
                                            Sinaliza despesas realizadas em dias da semana não permitidos.
                                        @elseif($rule->rule_type === 'duplicate_check')
                                            Previne envios duplicados (Mesmo CNPJ, Valor e Data).
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="active_{{ $rule->id }}"
                                        {{ $rule->is_active ? 'checked' : '' }}
                                        class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded cursor-pointer">
                                    <label for="active_{{ $rule->id }}"
                                        class="ml-2 block text-sm font-medium text-gray-900">Ativa</label>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                @if ($rule->rule_type === 'max_value')
                                    <div class="flex items-center space-x-3">
                                        <span class="text-sm font-medium text-gray-700">Valor Limite: R$</span>
                                        <input type="number" step="0.01" name="threshold" value="{{ $rule->threshold }}"
                                            class="block w-32 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2 border">
                                    </div>
                                @endif

                                @if ($rule->rule_type === 'forbidden_day' || $rule->rule_type === 'forbidden_days')
                                    <div>
                                        <span class="text-sm font-medium text-gray-700 block mb-3">Selecione os dias da
                                            semana proibidos:</span>
                                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                                            @php
                                                $days = [
                                                    0 => 'Dom',
                                                    1 => 'Seg',
                                                    2 => 'Ter',
                                                    3 => 'Qua',
                                                    4 => 'Qui',
                                                    5 => 'Sex',
                                                    6 => 'Sáb',
                                                ];
                                                $selectedDays = $rule->forbidden_days ?? [0, 6];
                                            @endphp
                                            @foreach ($days as $val => $label)
                                                <label
                                                    class="flex items-center space-x-2 cursor-pointer p-2 rounded hover:bg-gray-100 transition-colors">
                                                    <input type="checkbox" name="forbidden_days[]"
                                                        value="{{ $val }}"
                                                        {{ in_array($val, $selectedDays) ? 'checked' : '' }}
                                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                    <span
                                                        class="text-xs font-semibold text-gray-700">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Salvar Alterações
                                </button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
