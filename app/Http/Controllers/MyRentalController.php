<?php

namespace App\Http\Controllers;

use App\Models\Rental;

class MyRentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with([
            'item.owner',
            'payment',
            'reviews'
        ])
            ->where('renter_id', auth()->id())
            ->latest()
            ->get();

        return view('rentals.index', compact('rentals'));
    }
}
