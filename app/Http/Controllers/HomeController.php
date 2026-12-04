<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $items = Item::with(['owner', 'category', 'images'])
            ->where('status', 'active')

            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('pickup_location', 'like', "%{$search}%");
                });
            })

            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })

            ->latest()
            ->get();

        return view('home', compact('categories', 'items'));
    }
}
