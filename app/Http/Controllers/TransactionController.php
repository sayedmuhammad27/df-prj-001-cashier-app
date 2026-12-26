<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $transaction = new Transaction();
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transaction.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
