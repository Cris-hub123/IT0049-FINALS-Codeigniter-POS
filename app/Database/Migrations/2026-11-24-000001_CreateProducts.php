<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateProducts extends Migration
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
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'stock_quantity' => ['type' => 'INT', 'default' => 0],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', false, ['ENGINE' => 'InnoDB']);
    }
    public function down()
    {
        $this->assertTarget();
        $this->forge->dropTable('products');
    }
}
