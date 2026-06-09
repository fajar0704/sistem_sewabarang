<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function item()
    {
        $categories = Category::get();
        $items = Item::filter(request(['search', 'category']))->paginate(6)->withQueryString();
        return view('user.barang.index', compact(['items', 'categories']));
    }

    public function detail(Item $item)
    {
        return view('user.barang.detail', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $transaction = new Transaction;
        $transaction->user_id = Auth::user()->id;
        $transaction->item_id = $item->id;

        $start = Carbon::parse($request->start)->toDateString();
        $end = Carbon::parse($request->end)->toDateString();

        $transaction->start_date = $start;
        $transaction->end_date = $end;

        $totalDays = Carbon::parse($start)->diffInDays(Carbon::parse($end));

        $transaction->amount = $request->amount;

        $totalPrice = $item->price * $totalDays * $transaction->amount;

        $transaction->price = $totalPrice;
        $transaction->status = str('Pending');
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.serverKey');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

        $params = array(
            'transaction_details' => array(
                'order_id' => rand(),
                'gross_amount' => $totalPrice,
            ),
            'customer_details' => array(
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email
            )
        );
        
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $transaction->snap_token = $snapToken;
        $transaction->save();

        return view('user.barang.payment', compact('item', 'start', 'end', 'totalDays', 'totalPrice', 'transaction'));
    }

    public function success(Transaction $transaction, Item $item)
    {
        $transaction->status = str('In Book');
        $transaction->update();
        $item->quantity = $item->quantity - $transaction->amount;
        $item->update();
        return redirect()->route('user.transaction')->with('success', 'Thanks, Your Payment is Success');
    }

    public function about()
    {
        return view('user.about');
    }
    public function contact()
    {
        return view('user.contact');
    }

    public function transaction()
    {
        $transactions = Transaction::where('user_id', Auth::user()->id)->latest()->paginate(10);
        return view('user.transaction', compact('transactions'));
    }
}
