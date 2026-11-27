<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;
use Throwable;

class DemonstrationSeeder extends Seeder
{
    public function run()
    {
        if (! is_cli() || ENVIRONMENT !== 'development'
            || $this->db->getDatabase() !== 'pos_demo_db'
            || getenv('POS_DEMO_SEED') !== 'fictional-retail') {
            throw new RuntimeException('Demo seed requires CLI, development, pos_demo_db and explicit POS_DEMO_SEED opt-in.');
        }

        $products = [
            ['Bottled Water 500 mL', '15.00', 48],
            ['Instant Noodles - Chicken', '18.50', 36],
            ['Canned Sardines 155 g', '27.50', 24],
            ['White Sugar 1 kg', '85.00', 8],
            ['Bath Soap 135 g', '38.00', 20],
            ['White Bread Loaf', '72.00', 6],
            ['Powdered Milk 300 g', '125.00', 12],
            ['Coffee Sachet', '12.50', 60],
            ['Laundry Detergent 500 g', '64.00', 15],
            ['Canned Corned Beef 150 g', '42.00', 18],
        ];
        $customers = [
            ['Ana Reyes', 'ana.reyes@example.invalid'],
            ['Miguel Santos', 'miguel.santos@example.invalid'],
            ['Patricia Cruz', 'patricia.cruz@example.invalid'],
            ['Jose Dela Cruz', 'jose.delacruz@example.invalid'],
        ];
        $now = (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i:s');
        if (! $this->db->transBegin()) throw new RuntimeException('Could not begin demo seed.');
        try {
            foreach ($products as [$name, $price, $stock]) {
                if ($this->db->table('products')->where('name', $name)->countAllResults() > 0) continue;
                if (! $this->db->table('products')->insert([
                    'name' => $name, 'price' => $price, 'stock_quantity' => $stock,
                    'image' => null, 'created_at' => $now,
                ])) throw new RuntimeException('Could not insert demo product.');
            }
            foreach ($customers as [$name, $email]) {
                if ($this->db->table('customers')->where('full_name', $name)->where('email', $email)->countAllResults() > 0) continue;
                if (! $this->db->table('customers')->insert([
                    'full_name' => $name, 'email' => $email, 'phone' => null, 'created_at' => $now,
                ])) throw new RuntimeException('Could not insert demo customer.');
            }
            if (! $this->db->transStatus() || ! $this->db->transCommit()) throw new RuntimeException('Could not commit demo seed.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}
