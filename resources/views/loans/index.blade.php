<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

        <form method="GET" action="{{ route('loans.index') }}" class="flex items-end gap-3">
            <label class="flex flex-col gap-1 text-sm font-semibold text-stone-700 dark:text-stone-300">
                Filter type
                <select name="type" class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
                    <option value="">All types</option>
                    <option value="daily" @selected($type === 'daily')>Daily</option>
                    <option value="weekly" @selected($type === 'weekly')>Weekly</option>
                    <option value="monthly" @selected($type === 'monthly')>Monthly</option>
                </select>
            </label>
            <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">
                Filter
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Balance</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4 tabular-nums">{{ $loan->id }}</td>
                            <th scope="row" class="px-5 py-4 font-semibold">
                                <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-700 hover:underline dark:text-teal-300">
                                    {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                                </a>
                            </th>
                            <td class="px-5 py-4 capitalize">{{ $loan->type }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $loan->principal, 2) }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $loan->balance, 2) }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold capitalize dark:bg-stone-800">
                                    {{ $loan->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
