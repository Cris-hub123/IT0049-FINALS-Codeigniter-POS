<?php
namespace App\Libraries;
use App\Exceptions\SaleException;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use App\Models\UserModel;
use App\Models\SaleModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;
use Throwable;
class SaleTransaction
{
    protected BaseConnection $db;
    public function __construct(?BaseConnection $db = null) { $this->db = $db ?? Database::connect(); }
    public function record(int $productId, int $quantity, ?int $customerId, int $staffId): int
    {
        if ($quantity < 1 || $quantity > 2147483647) throw new SaleException('quantity', 'Enter a positive whole-number quantity.');
        if (! $this->db->transBegin()) throw new SaleException('sale', 'The sale could not be started. Please try again.');
        try {
            $products = new ProductModel($this->db);
            $product = $products->lockForSale($productId);
            if ($product === null) throw new SaleException('product_id', 'The selected product is no longer available.');
            if (! (new UserModel($this->db))->lockReference($staffId)) throw new SaleException('sale', 'Your staff account is no longer available. Please sign in again.');
            if ($customerId !== null && ! (new CustomerModel($this->db))->lockReference($customerId)) throw new SaleException('customer_id', 'The selected customer no longer exists.');
            $stock = (int) $product['stock_quantity'];
            if ($stock < $quantity) throw new SaleException('quantity', 'Not enough stock. Only ' . $stock . ' units are available.');
            $price = Money::cents((string) $product['price']);
            // Check before multiplying, avoiding integer overflow and DECIMAL overflow.
            if ($price > 0 && $quantity > intdiv(Money::MAX_CENTS, $price)) throw new SaleException('quantity', 'The transaction total exceeds the supported maximum of ₱99,999,999.99. Reduce the quantity.');
            $total = Money::decimal($price * $quantity);
            if (! $products->deductForSale($productId, $quantity)) throw new RuntimeException('Stock update failed.');
            $id = $this->insertSale(['product_id' => $productId, 'customer_id' => $customerId, 'sold_by' => $staffId,
                'quantity' => $quantity, 'total_price' => $total,
                'created_at' => (new \DateTimeImmutable('now', new \DateTimeZone(config('App')->appTimezone)))->format('Y-m-d H:i:s')]);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) throw new RuntimeException('Transaction commit failed.');
            return $id;
        } catch (Throwable $error) {
            $this->db->transRollback();
            if ($error instanceof SaleException) throw $error;
            throw new SaleException('sale', 'The sale could not be completed. No inventory or sales changes were saved. Refresh and try again.');
        }
    }
    protected function insertSale(array $data): int
    {
        $id = (new SaleModel($this->db))->insert($data, true);
        if ($id === false) throw new RuntimeException('Sale insertion failed.');
        return (int) $id;
    }
}
