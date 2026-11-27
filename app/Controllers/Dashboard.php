<?php
namespace App\Controllers;
use App\Models\SaleModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;
class Dashboard extends BaseController
{
    public function index(): string
    {
        $sales = new SaleModel(); $products = new ProductModel();
        $today = (new \DateTimeImmutable('now', new \DateTimeZone(config('App')->appTimezone)))->format('Y-m-d');
        return view('dashboard/index', ['title' => 'Dashboard', 'activeNav' => 'dashboard',
            'summary' => $sales->summary(), 'todaySummary' => $sales->summary($today), 'today' => $today,
            'inventory' => $products->inventorySummary(), 'customerCount' => (new CustomerModel())->countAllResults(),
            'restockProducts' => $products->restockList(), 'recentSales' => $sales->recent()]);
    }
}
