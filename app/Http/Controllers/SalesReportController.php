<?php

namespace App\Http/Controllers;

use Illuminate\Http\Request;
use App\SalesReport;

class SalesReportController extends Controller
{
    public function index()
    {
        $salesReports = SalesReport::all();
        return view('sales_reports', compact('salesReports'));
    }

    public function create()
    {
        return view('sales_report.create');
    }

    public function store(Request $request)
    {
        $salesReport = new SalesReport();
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report created successfully.');
    }

    public function edit(SalesReport $salesReport)
    {
        return view('sales_report.edit', compact('salesReport'));
    }

    public function update(Request $request, SalesReport $salesReport)
    {
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report updated successfully.');
    }

    public function destroy(SalesReport $salesReport)
    {
        $salesReport->delete();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report deleted successfully.');
    }
}
