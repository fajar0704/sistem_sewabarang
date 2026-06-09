<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Overdue;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OverdueController extends Controller
{
    public function index()
    {
        $overdues = Overdue::where('user_id', Auth::user()->id)->get();
        return view('user.overdue.index', compact('overdues'));
    }
    public function payment(Overdue $overdue)
    {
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
                'gross_amount' => $overdue->price,
            ),
            'customer_details' => array(
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email
            )
        );
        
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $overdue->snap_token = $snapToken;
        $overdue->update();
        return view('user.overdue.payment', compact('overdue'));
    }

    public function success(Overdue $overdue)
    {
        $trans = Transaction::where('id', $overdue->transaction_id)->first();
        $item = Item::where('id', $overdue->trans->item_id)->first();
        $item->quantity = $item->quantity + $overdue->trans->amount;
        $trans->status = str('Completed');
        $overdue->status = str('Completed');
        $trans->update();
        $overdue->update();
        $item->update();

        return redirect()->route('user.overdue')->with('success', 'Payment Success!!');
    }
}
