@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-green-600 rounded-xl shadow-xl py-8 px-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->full_name }}</h1>
        <p class="text-green-50 text-base">You can manage books, students, and track all borrowing transactions from this dashboard.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Total Books -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6 flex items-center">
                <div class="flex-shrink-0 p-3 rounded-lg bg-blue-50 border border-blue-100">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Total Books
                        </dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-bold text-gray-900">
                                {{ $totalBooks }}
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                <div class="text-sm">
                    <a href="{{ route('books.index') }}" class="font-medium text-blue-600 hover:text-blue-500 flex items-center gap-1">
                        View all books <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Active Students -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6 flex items-center">
                <div class="flex-shrink-0 p-3 rounded-lg bg-green-50 border border-green-100">
                    <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Active Students
                        </dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-bold text-gray-900">
                                {{ $activeStudents }}
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                <div class="text-sm">
                    <a href="{{ route('students.index') }}" class="font-medium text-green-600 hover:text-green-500 flex items-center gap-1">
                        Manage students <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Pending Returns -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6 flex items-center">
                <div class="flex-shrink-0 p-3 rounded-lg bg-amber-50 border border-amber-100">
                    <svg class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Pending Returns
                        </dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-bold text-gray-900">
                                {{ $pendingReturns }}
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                <div class="text-sm">
                    <a href="{{ route('transactions.returnForm') }}" class="font-medium text-amber-600 hover:text-amber-500 flex items-center gap-1">
                        Process returns <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Overdue Books -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
    <div class="p-6 flex items-center">
        <div class="flex-shrink-0 p-3 rounded-lg {{ $overdueBooks > 0 ? 'bg-red-100' : 'bg-green-100' }} shadow-sm">
            <svg class="h-8 w-8 {{ $overdueBooks > 0 ? 'text-red-700' : 'text-green-700' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div class="ml-5 w-0 flex-1">
            <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                    Overdue Books
                </dt>
                <dd class="flex items-baseline">
                    <div class="text-3xl font-bold text-gray-900">
                        {{ $overdueBooks }}
                    </div>
                </dd>
            </dl>
        </div>
    </div>
    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
        <div class="text-sm">
            <span class="font-medium {{ $overdueBooks > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ $overdueBooks > 0 ? 'Requires attention' : 'All clear!' }}
            </span>
        </div>
    </div>
</div>
    </div>

    <!-- Secondary Stats Row -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 mb-8">
        <!-- Active Borrowers -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="px-6 py-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Active Borrowers
                    <span class="ml-auto text-sm font-normal text-gray-500">{{ $activeBorrowers }} total</span>
                </h3>
                @if($activeBorrowersList->count() > 0)
                    <div class="space-y-3">
                        @foreach($activeBorrowersList as $student)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <div class="flex items-center min-w-0">
                                    <img class="h-8 w-8 rounded-full bg-gray-100 flex-shrink-0" 
                                         src="{{ $student->profile_picture_url }}" 
                                         alt="{{ $student->firstname }}">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $student->lastname }}, {{ $student->firstname }}</p>
                                        <p class="text-xs text-gray-500">{{ $student->student_id }}</p>
                                    </div>
                                </div>
                                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ $student->borrowed_books_count }} {{ Str::plural('book', $student->borrowed_books_count) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    @if($activeBorrowersList->hasPages())
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <div class="flex items-center justify-between text-xs">
                                @if($activeBorrowersList->onFirstPage())
                                    <span class="text-gray-400 cursor-not-allowed">&larr; Previous</span>
                                @else
                                    <a href="{{ $activeBorrowersList->previousPageUrl() }}" class="text-green-600 hover:text-green-800 font-medium">&larr; Previous</a>
                                @endif
                                <span class="text-gray-500">Page {{ $activeBorrowersList->currentPage() }} of {{ $activeBorrowersList->lastPage() }}</span>
                                @if($activeBorrowersList->hasMorePages())
                                    <a href="{{ $activeBorrowersList->nextPageUrl() }}" class="text-green-600 hover:text-green-800 font-medium">Next &rarr;</a>
                                @else
                                    <span class="text-gray-400 cursor-not-allowed">Next &rarr;</span>
                                @endif
                            </div>
                        </div>
                    @endif
                @else
                    <p class="text-sm text-gray-500">No active borrowers at the moment.</p>
                @endif
            </div>
        </div>

        <!-- Most Borrowed Books -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="px-6 py-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    Top Books This Month
                </h3>
                @if($mostBorrowedBooks->count() > 0)
                    <div class="space-y-3">
                        @foreach($mostBorrowedBooks as $book)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $book->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $book->author }}</p>
                                </div>
                                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $book->borrow_count }} borrows
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No borrowing activity this month yet.</p>
                @endif
            </div>
        </div>
    </div>

    
@endsection
