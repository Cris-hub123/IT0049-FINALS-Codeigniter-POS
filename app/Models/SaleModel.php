<?php
namespace App\Models;
use CodeIgniter\Model;
use CodeIgniter\Exceptions\PageNotFoundException;
class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['product_id', 'customer_id', 'sold_by', 'quantity', 'total_price', 'created_at'];
    protected $useTimestamps = false;
    private function joined()
    {
        return $this->select('sales.*, products.name AS product_name, products.image AS product_image, customers.full_name AS customer_name, users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id')->join('customers', 'customers.id = sales.customer_id', 'left')->join('users', 'users.id = sales.sold_by');
    }
    private function filters($builder, string $q, string $from, string $to): void
    {
        if ($q !== '') $builder->groupStart()->like('products.name', $q)->orLike('customers.full_name', $q)->orLike('users.full_name', $q)->orLike('users.username', $q)->orLike('sales.id', $q)->groupEnd();
        if ($from !== '') $builder->where('sales.created_at >=', $from . ' 00:00:00');
        if ($to !== '') $builder->where('sales.created_at <=', $to . ' 23:59:59');
    }
    public function history(string $q, string $from, string $to): array
    {
        $this->joined(); $this->filters($this, $q, $from, $to);
        $sales = $this->orderBy('sales.created_at', 'DESC')->orderBy('sales.id', 'DESC')->paginate(10);
        $builder = $this->db->table('sales')->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')->join('users', 'users.id = sales.sold_by');
        $this->filters($builder, $q, $from, $to);
        $totals = $builder->select('COUNT(*) AS transactions, COALESCE(SUM(sales.total_price), 0.00) AS revenue', false)->get()->getRowArray();
        return ['sales' => $sales, 'pager' => $this->pager, 'totals' => $totals];
    }
    public function detail(int $id): array
    {
        return $this->joined()->where('sales.id', $id)->first() ?? throw PageNotFoundException::forPageNotFound('Sale not found.');
    }
    public function recent(int $limit = 5): array
    {
        return $this->joined()->orderBy('sales.created_at', 'DESC')->orderBy('sales.id', 'DESC')->findAll($limit);
    }
    public function summary(string $day = ''): array
    {
        $builder = $this->db->table('sales');
        if ($day !== '') $builder->where('created_at >=', $day . ' 00:00:00')->where('created_at <=', $day . ' 23:59:59');
        return $builder->select('COUNT(*) AS transactions, COALESCE(SUM(total_price), 0.00) AS revenue', false)->get()->getRowArray();
    }
}
