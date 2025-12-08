@extends('layouts.app')

@section('title', 'Borrow Book')

@section('content')
    <div class="max-w-7xl mx-auto mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">New Transaction</h1>
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 flex items-center gap-1">
        </a>
    </div>

    <div class="max-w-7xl mx-auto">
        <div class="md:grid md:grid-cols-3 md:gap-6 mb-10">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Borrowing Details</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Create a new borrowing record. Ensure the student currently has no overdue books before proceeding.
                    </p>
                    <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-100">
                        <p class="text-xs text-blue-700">
                            <strong>Note:</strong> Standard lending period is 7 days.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-5 md:mt-0 md:col-span-2">
                <form action="{{ route('transactions.borrow') }}" method="POST" class="shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl md:col-span-2 bg-white">
                    @csrf
                    <div class="px-4 py-6 sm:p-8">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            
                            <div class="sm:col-span-6">
                                <label for="student_id" class="block text-sm font-medium leading-6 text-gray-900">Select Student</label>
                                <div class="mt-2">
                                    <select id="student_id" name="student_id" class="block w-full rounded-md border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6" required>
                                        <option value="">Search or select a student...</option>
                                        @foreach($students as $s)
                                            <option value="{{ $s->id }}">{{ $s->lastname }}, {{ $s->firstname }} ({{ $s->student_id }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="book_id" class="block text-sm font-medium leading-6 text-gray-900">Select Book</label>
                                <div class="mt-2">
                                    <select id="book_id" name="book_id" class="block w-full rounded-md border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6" required>
                                        <option value="">Search or select a book...</option>
                                        @foreach($books as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->available_copies }} available)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="due_date" class="block text-sm font-medium leading-6 text-gray-900">Due Date</label>
                                <div class="mt-2">
                                    <input type="date" 
                                           name="due_date" 
                                           id="due_date" 
                                           value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}"
                                           class="block w-full rounded-md border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6" 
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 px-4 py-4 sm:px-8 bg-gray-50 rounded-b-xl">
                        <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
                        <button type="submit" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                            Confirm Borrowing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto mt-8">
        <div class="sm:flex sm:items-center mb-4">
            <div class="sm:flex-auto">
                <h3 class="text-lg font-semibold leading-6 text-gray-900">Active Transactions</h3>
                <p class="mt-1 text-sm text-gray-500">A list of all books currently out with students.</p>
            </div>
        </div>
        
        <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 sm:pl-6">Book</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Student</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Dates</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Txn No</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($activeBorrowings as $txn)
                            @php
                                $isOverdue = $txn->due_date < now();
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-green-100 text-green-600 rounded flex items-center justify-center font-bold text-sm mr-3">
                                            {{ substr($txn->book->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-gray-900 font-medium">{{ $txn->book->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $txn->book->author }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <div class="flex items-center">
                                        <img class="h-8 w-8 rounded-full bg-gray-100" 
                                             src="https://ui-avatars.com/api/?name={{ urlencode($txn->student->firstname . ' ' . $txn->student->lastname) }}&color=7F9CF5&background=EBF4FF" 
                                             alt="">
                                        <div class="ml-3">
                                            <div class="text-gray-900 font-medium">{{ $txn->student->lastname }}, {{ $txn->student->firstname }}</div>
                                            <div class="text-xs text-gray-400">{{ $txn->student->student_id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    @if($isOverdue)
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                                            Overdue
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                            Active
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <div class="flex flex-col">
                                        <span class="text-xs text-gray-400">Due:</span>
                                        <span class="font-medium {{ $isOverdue ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ $txn->due_date->format('M d, Y') }}
                                        </span>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 font-mono text-xs">
                                    #{{ $txn->txn_no }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="h-10 w-10 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <span>No active borrowings found.</span>
                                    </div>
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
@endsection