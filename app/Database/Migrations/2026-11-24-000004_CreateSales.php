<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateSales extends Migration
{
    private function assertTarget(): void
    {
        if ($this->db->getDatabase() !== 'pos_system_db') {
            throw new \RuntimeException('POS migrations require pos_system_db.');
        }
    }
    public function up()
    {
        $this->assertTarget();
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'product_id' => ['type' => 'INT'],
            'customer_id' => ['type' => 'INT', 'null' => true],
            'sold_by' => ['type' => 'INT'],
            'quantity' => ['type' => 'INT'],
            'total_price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('sold_by', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('sales', false, ['ENGINE' => 'InnoDB']);
    }
    public function down()
    {
        $this->assertTarget();
        $this->forge->dropTable('sales');
    }
}
