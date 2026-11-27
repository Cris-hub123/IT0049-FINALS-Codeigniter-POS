<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateCustomers extends Migration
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
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('customers', false, ['ENGINE' => 'InnoDB']);
    }
    public function down()
    {
        $this->assertTarget();
        $this->forge->dropTable('customers');
    }
}
