<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-8">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-medium text-teal-700 hover:underline dark:text-teal-300">
                &larr; All loans
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Loan #{{ $loan->id }}</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Debtor</dt>
                    <dd>
                        <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-700 hover:underline dark:text-teal-300">
                            {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Type</dt>
                    <dd>{{ ucfirst($loan->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Terms</dt>
                    <dd>{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Principal</dt>
                    <dd>₱{{ number_format($loan->principal, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="text-2xl font-semibold">Payments</h2>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($loan->payments as $payment)
                            <tr>
                                <td class="px-5 py-4">{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td class="px-5 py-4">{{ $payment->or_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payee }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>