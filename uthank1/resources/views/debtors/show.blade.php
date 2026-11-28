<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            
            <hr>
            <div class="grid-cols-2 grid">
                <div><b>Last Name:</b></div>
                <div>{{ $debtor->lname }}</div>
            </div>
             
            <div class="grid-cols-2 grid">
                <div><b>First Name:</b></div>
                <div>{{ $debtor->fname }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div><b>Address:</b></div>
                <div>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div><b>Phone Number:</b></div>
                <div>{{ $debtor->cell_no }}</div>
            </div>
        </div>
      

        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>
            <form method="GET" action="{{ route('debtors.show', $debtor) }}" class="flex flex-wrap items-end gap-3 py-4">
                <div class="flex flex-col gap-1">
                    <label for="type" class="text-sm font-medium">Filter Type</label>
                    <select id="type" name="type" class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
                        <option value="" @selected($filterType === null)>All types</option>
                        <option value="daily" @selected($filterType === 'daily')>Daily</option>
                        <option value="weekly" @selected($filterType === 'weekly')>Weekly</option>
                        <option value="monthly" @selected($filterType === 'monthly')>Monthly</option>
                    </select>
                </div>
                @error('type')
                    <p class="w-full text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
            
            

            <table class="w-full">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Loan ID</th>
                        <th class="border px-4 py-2">Debtor</th>
                        <th class="border px-4 py-2">Type</th>
                        <th class="border px-4 py-2">Terms</th>
                        <th class="border px-4 py-2">Principal</th>
                        <th class="border px-4 py-2">Balance</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                  @forelse ($loans as $loan)
                    <tr>
                        <td class="border px-4 py-2">{{ $loan->id }}</td>
                        <td class="border px-4 py-2">{{ $debtor->fname }} {{ $debtor->lname }}</td>
                        <td class="border px-4 py-2">{{ $loan->type }}</td>
                        <td class="border px-4 py-2">{{ $loan->terms }}</td>
                        <td class="border px-4 py-2">{{ $loan->principal }}</td>
                        <td class="border px-4 py-2">{{ $loan->Balance }}</td>
                        <td class="border px-4 py-2"></td>

                    </tr>
                  @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center">
                            {{ $filterType === null ? 'No loans yet.' : 'No loans match this filter.' }}
                        </td>
                    </tr>
                  @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-layouts.app>