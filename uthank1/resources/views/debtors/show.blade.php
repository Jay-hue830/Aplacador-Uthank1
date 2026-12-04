<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-8">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-medium text-teal-700 hover:underline dark:text-teal-300">
                &larr; All debtors
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">{{ $debtor->fname }} {{ $debtor->lname }}</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                    <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Phone</dt>
                    <dd>{{ $debtor->cell_no }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Credit Limit</dt>
                    <dd>₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-2xl font-semibold">Loans</h2>
                <form method="GET" action="{{ route('debtors.show', $debtor) }}" class="flex items-center gap-2">
                    <label for="type" class="text-sm font-medium">Filter by type</label>
                    <select id="type" name="type" onchange="this.form.submit()"
                        class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
                        <option value="" @selected($filterType === null)>All types</option>
                        <option value="daily" @selected($filterType === 'daily')>Daily</option>
                        <option value="weekly" @selected($filterType === 'weekly')>Weekly</option>
                        <option value="monthly" @selected($filterType === 'monthly')>Monthly</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Loan ID</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($loans as $loan)
                            <tr>
                                <th scope="row" class="px-5 py-4 font-semibold">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-teal-700 hover:underline dark:text-teal-300">
                                        {{ $loan->id }}
                                    </a>
                                </th>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                    {{ $filterType === null ? 'No loans yet.' : 'No loans match this filter.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>