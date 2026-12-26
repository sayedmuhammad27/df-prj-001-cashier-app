<?php

namespace App\Http/Controllers;

use Illuminate\Http\Request;
use App\Financial;

class FinancialController extends Controller
{
    public function index()
    {
        $financials = Financial::all();
        return view('financials', compact('financials'));
    }

    public function create()
    {
        return view('financial.create');
    }

    public function store(Request $request)
    {
        $financial = new Financial();
        $financial->transaction_id = $request->transaction_id;
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial created successfully.');
    }

    public function edit(Financial $financial)
    {
        return view('financial.edit', compact('financial'));
    }

    public function update(Request $request, Financial $financial)
    {
        $financial->transaction_id = $request->transaction_id;
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial updated successfully.');
    }

    public function destroy(Financial $financial)
    {
        $financial->delete();
        return redirect()->route('financials.index')->with('success', 'Financial deleted successfully.');
    }
}
