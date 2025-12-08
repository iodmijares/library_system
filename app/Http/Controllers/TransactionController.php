<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Student;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function borrowForm()
    {
        $students = Student::orderBy('lastname')->get();
        
        // Filter books: Active AND has available copies
        $books = Book::where('isActive', true)
                     ->where('available_copies', '>', 0)
                     ->orderBy('name')
                     ->get();

        // Get currently active borrowings for display
        // Get currently active borrowings for display
        $activeBorrowings = Transaction::with(['student', 'book'])
                                       ->where('status', 'borrowed')
                                       ->latest('date_borrowed')
                                       ->paginate(10);

        return view('transactions.borrow', compact('students', 'books', 'activeBorrowings'));
    }

    public function borrow(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date',
        ]);

        // Check if book has available copies
        $book = Book::find($data['book_id']);
        
        if (!$book || $book->available_copies <= 0) {
            return redirect()->back()
                ->with('error', 'This book has no available copies.')
                ->withInput();
        }

        $txnNo = strtoupper(Str::random(8));

        $transaction = Transaction::create([
            'txn_no' => $txnNo,
            'student_id' => $data['student_id'],
            'book_id' => $data['book_id'],
            'date_borrowed' => now(),
            'by' => auth()->user() ? auth()->user()->full_name ?? auth()->user()->firstname : 'System',
            'due_date' => $data['due_date'],
            'status' => 'borrowed',
        ]);

        // Decrement available copies
        $book->decrement('available_copies');

        // Retrieve details for the success message
        $student = Student::find($data['student_id']);
        $studentName = $student ? $student->firstname . ' ' . $student->lastname : 'Student';
        $bookTitle = $book ? $book->name : 'Book';

        return redirect()->route('transactions.borrowForm')->with('success', "Book '{$bookTitle}' borrowed by {$studentName} (TXN: {$txnNo})");
    }

    public function returnForm()
    {
        // FIX: Fetch active borrowings to populate the table in the view
        // Get currently active borrowings for display
        $activeBorrowings = Transaction::with(['student', 'book'])
                                       ->where('status', 'borrowed')
                                       ->latest('date_borrowed')
                                       ->paginate(10);

        return view('transactions.return', compact('activeBorrowings'));
    }

    public function markReturned(Request $request)
    {
        $data = $request->validate([
            'txn_no' => 'required|exists:transactions,txn_no',
        ]);

        // Find the transaction or fail
        $txn = Transaction::where('txn_no', $data['txn_no'])->firstOrFail();
        
        // Only increment if not already returned
        if ($txn->status === 'borrowed') {
            // Update status and return date
            $txn->update([
                'status' => 'returned',
                'date_returned' => now(), // Important: Record when it was returned
            ]);
            
            // Increment available copies
            $book = Book::find($txn->book_id);
            if ($book) {
                $book->increment('available_copies');
            }

            return redirect()->back()->with('success', "Book marked as returned (TXN: {$txn->txn_no})");
        }

        return redirect()->back()->with('info', 'This transaction was already marked as returned.');
    }
}