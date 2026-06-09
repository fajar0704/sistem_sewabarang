<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(){
        $transactions = Transaction::get();
        return view('admin.transaction.index', compact('transactions'));
    }

    public function edit(Transaction $transaction){
        return view('admin.transaction.edit', compact('transactions'));
    }
    public function update(Request $request, Transaction $transaction){
        $transaction->status = $request->status;
        $transaction->update();
        $item = Item::where('id', $transaction->item_id)->first();
        $item->quantity += $transaction->amount;
        $item->update();
        return redirect()->route('admin.transaction')->with('success', 'Status Transaction Updated to '. $request->status);
    }

    public function destroy(Transaction $transaction){
        $transaction->delete();
        return redirect()->route('admin.transaction')->with('success', 'Delete Transaction Success');
    }
}
