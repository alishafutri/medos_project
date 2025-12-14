<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionPayment;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->with('book')
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required',
            'quantity' => 'required|numeric|min:1',
        ]);

        $book = Book::findOrFail($request->book_id);

        $totalPrice = $book->price * $request->quantity;

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'unpaid',
        ]);

        return redirect()->route('transactions.order', $transaction->id);
    }

    public function order($transactionId)
    {
        $transaction = Transaction::with('book')
            ->where('user_id', auth()->id())
            ->findOrFail($transactionId);

        return view('categories.order', compact('transaction'));
    }

    public function payment(Request $request)
    {
        $transaction = Transaction::findOrFail($request->transaction_id);

        $code = 'BOOK-' . $transaction->id;

        $qr = QrCode::format('svg')->size(300)->generate($code);

        $path = 'barcodes/' . $code . '.svg';
        Storage::disk('public')->put($path, $qr);

        TransactionPayment::create([
            'transaction_id' => $transaction->id,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        return response()->json([
            'data' => [
                'transaction_id' => $transaction->id
            ]
        ]);
    }

    public function paymentPage($transactionId)
    {
        $transaction = Transaction::with(['book', 'payment'])
            ->findOrFail($transactionId);

        return view('categories.payment', compact('transaction'));
    }

    public function uploadProof($transactionId)
    {
        Transaction::where('id', $transactionId)->update([
            'status' => 'paid'
        ]);

        TransactionPayment::where('transaction_id', $transactionId)->update([
            'paid_date' => now()
        ]);

        return redirect()->route('transactions.receipt', $transactionId);
    }

    public function receipt($transactionId)
    {
        $transaction = Transaction::with(['book', 'payment'])
            ->findOrFail($transactionId);

        return view('categories.receipt', compact('transaction'));
    }

    public function chartDataBuku()
    {
        $month = now()->format('m');

        $transactions = Transaction::where('status', 'paid')
            ->whereMonth('updated_at', $month)
            ->get()
            ->groupBy(function($transaction){
                return \Carbon\Carbon::parse($transaction->updated_at)->format('Y-m-d');
            })->toArray();

        $labels = array_keys($transactions);
        $data = [];
        foreach ($transactions as $item){
            array_push($data, count($item)); 
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }


    public function exportPdf($transactionId)
    {
        $transaction = Transaction::with(['book', 'payment'])
            ->findOrFail($transactionId);

        $pdf = Pdf::loadView('categories.export-pdf', compact('transaction'));

        return $pdf->download('INVOICE-BUKU-' . $transactionId . '.pdf');
    }
}
