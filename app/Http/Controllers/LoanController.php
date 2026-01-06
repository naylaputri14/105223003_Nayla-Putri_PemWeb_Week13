<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function borrow(Item $item)
    {
        if ($item->stock <= 0) {
            return back();
        }

        DB::transaction(function () use ($item) {
            $item->decrement('stock');

            Loan::create([
                'user_id' => 1,
                'item_id' => $item->id,
                'borrowed_at' => now(),
                'status' => 'borrowed'
            ]);
        });

        return back();
    }

    public function return(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $loan->update(['status' => 'returned']);
            $loan->item->increment('stock');
        });

        return back();
    }
}
