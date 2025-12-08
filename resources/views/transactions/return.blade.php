@extends('layouts.app')

@section('title', 'Return Book')

@section('content')
    <div class="max-w-7xl mx-auto mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Return Processing</h1>
    </div>

    <div class="max-w-7xl mx-auto">
        <div class="md:grid md:grid-cols-3 md:gap-6 mb-10">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Manual Return</h3>
                    <p class="mt-2 text-sm text-gray-600">
                    Enter the Transaction Number (TXN).
                    </p>
                </div>
            </div>
            <div class="mt-5 md:mt-0 md:col-span-2">
                <form action="{{ route('transactions.markReturned') }}" method="POST" class="shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl bg-white">
                    @csrf
                    <div class="px-4 py-6 sm:p-8">
                        <label for="txn_no" class="block text-sm font-medium leading-6 text-gray-900">Transaction Number</label>
                        <div class="mt-2 relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 14.5V12m0 0v10m0-10h10m-10 0H3" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="txn_no" 
                                   id="txn_no" 
                                   class="block w-full rounded-md border-0 py-3 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6 uppercase tracking-wider font-mono" 
                                   placeholder="ENTER TXN NUMBER" 
                                   autofocus
                                   required>
                        </div>
                    </div>
                    <div class="flex items-center justify-end border-t border-gray-900/10 px-4 py-4 sm:px-8 bg-gray-50 rounded-b-xl">
                        <button type="submit" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                            Process Return
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-10">
            <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">Pending Returns (Click to Return)</h3>
            
            <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 sm:pl-6">Book Details</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Borrowed By</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Due Date</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($activeBorrowings as $txn)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="font-medium text-gray-900">{{ $txn->book->name }}</div>
                                        <div class="text-xs text-gray-500 font-mono mt-1">TXN: {{ $txn->txn_no }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <div class="font-medium text-gray-900">{{ $txn->student->lastname }}, {{ $txn->student->firstname }}</div>
                                        <div class="text-xs text-gray-400">{{ $txn->student->student_id }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @if($txn->due_date < now())
                                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                                                Overdue ({{ $txn->due_date->format('M d') }})
                                            </span>
                                        @else
                                            <span class="text-gray-500">
                                                {{ $txn->due_date->format('M d, Y') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <form action="{{ route('transactions.markReturned') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="txn_no" value="{{ $txn->txn_no }}">
                                            <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-md transition-colors">
                                                Return Book<span class="sr-only">, {{ $txn->book->name }}</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                        No pending returns found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Pagination -->
            <div class="mt-4">
                {{ $activeBorrowings->links() }}
            </div>
        </div>
    </div>
@endsection