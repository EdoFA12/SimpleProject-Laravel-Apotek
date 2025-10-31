<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Medicine;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('medicine')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $medicines = Medicine::all();
        return view('transactions.create', compact('medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255'
        ]);

        $medicine = Medicine::findOrFail($request->medicine_id);
        
        if ($medicine->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock');
        }

        $total_price = $medicine->price * $request->quantity;

        Transaction::create([
            'medicine_id' => $request->medicine_id,
            'quantity' => $request->quantity,
            'total_price' => $total_price,
            'customer_name' => $request->customer_name
        ]);

        $medicine->update([
            'stock' => $medicine->stock - $request->quantity
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully');
    }
}