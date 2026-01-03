<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Paid</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        Rp {{ number_format($this->stats['total_paid'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-green-100 p-3 dark:bg-green-900">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Payments</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['total_payments'] }}</p>
                </div>
                <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Pending Payments</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['pending_payments'] }}</p>
                </div>
                <div class="rounded-lg bg-yellow-100 p-3 dark:bg-yellow-900">
                    <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Month Status -->
    <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
            Current Month: {{ date('F Y', mktime(0, 0, 0, $currentMonth, 1, $currentYear)) }}
        </h3>

        @if($this->currentMonthPayment)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Status</p>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                        @if($this->currentMonthPayment->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @elseif($this->currentMonthPayment->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                        @endif">
                        {{ ucfirst($this->currentMonthPayment->status) }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Amount</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        Rp {{ number_format($this->currentMonthPayment->amount, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        @else
            <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                <p class="text-sm text-red-800 dark:text-red-200">
                    You haven't made a payment for this month yet.
                </p>
            </div>
        @endif
    </div>

    <!-- Payment History -->
    <div class="rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
        <div class="border-b border-neutral-200 p-6 dark:border-neutral-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Payment History</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-neutral-200 dark:border-neutral-700">
                        <tr>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Period</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Amount</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Status</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Payment Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse($this->recentPayments as $payment)
                            <tr>
                                <td class="py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $payment->period }}
                                </td>
                                <td class="py-3 text-sm text-gray-900 dark:text-white">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium
                                        @if($payment->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                        @endif">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $payment->payment_date?->format('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No payment history yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

