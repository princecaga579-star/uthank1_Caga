<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            <hr>
            <dl class="mt-4 grid gap-3 text-sm">
                <div>
                    <dt class="font-semibold text-stone-600 dark:text-stone-400">Name</dt>
                    <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-stone-600 dark:text-stone-400">Location</dt>
                    <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-stone-600 dark:text-stone-400">Credit limit</dt>
                    <dd>₱{{ number_format((float) $debtor->credit_limit, 2) }}</dd>
                </div>
            </dl>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>
            <div class="mt-4 flex flex-col gap-3">
                @forelse ($debtor->loans as $loan)
                    <div class="rounded-lg border border-stone-200 p-4 dark:border-stone-800">
                        <div class="flex justify-between gap-4">
                            <div>
                                <p class="font-semibold capitalize">{{ $loan->type }} loan</p>
                                <p class="text-sm text-stone-600 dark:text-stone-400">{{ $loan->terms }} terms</p>
                            </div>
                            <span class="text-sm font-semibold capitalize">{{ $loan->status }}</span>
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <dt class="text-stone-600 dark:text-stone-400">Principal</dt>
                                <dd>₱{{ number_format((float) $loan->principal, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-stone-600 dark:text-stone-400">Balance</dt>
                                <dd>₱{{ number_format((float) $loan->balance, 2) }}</dd>
                            </div>
                        </dl>
                    </div>
                @empty
                    <p class="text-sm text-stone-600 dark:text-stone-400">No loans to display.</p>
                @endforelse
            </div>
        </div>
    </div>

</x-layouts.app>
