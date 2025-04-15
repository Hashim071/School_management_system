<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index() {
        $discounts = Discount::all();
        return view('accounts.discount', compact('discounts'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'discount_type' => 'required|in:Flat,Percentage',
            'amount' => 'required|numeric|min:0',
        ]);

        Discount::create($request->all());

        return redirect()->back()->with('success', 'Discount added successfully');
    }

    public function update(Request $request, Discount $discount) {
        $request->validate([
            'title' => 'required|string|max:255',
            'discount_type' => 'required|in:Flat,Percentage',
            'amount' => 'required|numeric|min:0',
        ]);

        $discount->update($request->all());

        return redirect()->back()->with('success', 'Discount updated successfully');
    }

    public function destroy(Discount $discount) {
        $discount->delete();
        return redirect()->back()->with('success', 'Discount deleted successfully');
    }
}
