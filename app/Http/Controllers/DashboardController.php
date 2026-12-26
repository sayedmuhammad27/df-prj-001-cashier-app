<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Product::join('sales_reports', 'products.id', '=', 'sales_reports.product_id')
            ->sum('sales_reports.total');

        $totalProducts = Product::count();

        $totalCustomers = Customer::count();

        $totalSuppliers = Supplier::count();

        $totalCashiers = Cashier::count();

        return view('dashboard', compact('totalSales', 'totalProducts', 'totalCustomers', 'totalSuppliers', 'totalCashiers'));
    }
}
