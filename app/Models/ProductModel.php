<?php
namespace App\Models;
class ProductModel extends ManagementModel
{
    protected $table = 'products';
    protected $allowedFields = ['name', 'price', 'stock_quantity', 'image', 'created_at'];
    protected array $publicColumns = ['id', 'name', 'price', 'stock_quantity', 'image', 'created_at'];
    protected array $searchColumns = ['name'];
    protected string $salesKey = 'product_id';

    public function lockForSale(int $id): ?array
    {
        return $this->db->query('SELECT id, name, price, stock_quantity FROM products WHERE id = ? FOR UPDATE', [$id])->getRowArray();
    }
    public function deductForSale(int $id, int $quantity): bool
    {
        return $this->builder()->where('id', $id)->where('stock_quantity >=', $quantity)
            ->set('stock_quantity', 'stock_quantity - ' . $quantity, false)->update() && $this->db->affectedRows() === 1;
    }
    public function saleOptions(): array
    {
        return $this->select('id, name, price, stock_quantity, image')->orderBy('name')->orderBy('id')->findAll();
    }
    public function inventorySummary(): array
    {
        $threshold = config('POS')->lowStockThreshold;
        return $this->db->table('products')->select('COUNT(*) AS product_count, COALESCE(SUM(stock_quantity), 0) AS units', false)
            ->select('COALESCE(SUM(stock_quantity = 0), 0) AS out_count', false)
            ->select('COALESCE(SUM(stock_quantity <= ' . (int) $threshold . '), 0) AS restock_count', false)->get()->getRowArray();
    }
    public function restockList(): array
    {
        return $this->where('stock_quantity <=', config('POS')->lowStockThreshold)->orderBy('stock_quantity')->orderBy('name')->findAll(5);
    }
}
