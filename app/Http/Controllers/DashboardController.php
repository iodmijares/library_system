<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $activeStudents = Student::whereNull('deleted_at')->count();
        $pendingReturns = Transaction::where('status', 'borrowed')->count();
        
        // Overdue books
        $overdueBooks = Transaction::where('status', 'borrowed')
            ->whereDate('due_date', '<', now())
            ->count();
        
        // Active borrowers (students with currently borrowed books)
        $activeBorrowers = Transaction::where('status', 'borrowed')
            ->distinct('student_id')
            ->count('student_id');
        
        // Active borrowers list with pagination (5 per page)
        $activeBorrowersList = Student::whereIn('id', function($query) {
                $query->select('student_id')
                    ->from('transactions')
                    ->where('status', 'borrowed')
                    ->distinct();
            })
            ->withCount(['transactions as borrowed_books_count' => function($query) {
                $query->where('status', 'borrowed');
            }])
            ->orderBy('lastname')
            ->paginate(5, ['*'], 'borrowers_page');
        
        // Most borrowed books this month
        $mostBorrowedBooks = Book::select('books.*')
            ->join('transactions', 'books.id', '=', 'transactions.book_id')
            ->whereMonth('transactions.date_borrowed', now()->month)
            ->whereYear('transactions.date_borrowed', now()->year)
            ->groupBy('books.id')
            ->selectRaw('books.*, COUNT(transactions.id) as borrow_count')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBooks', 
            'activeStudents', 
            'pendingReturns', 
            'overdueBooks', 
            'activeBorrowers',
            'activeBorrowersList',
            'mostBorrowedBooks'
        ));
    }
}
