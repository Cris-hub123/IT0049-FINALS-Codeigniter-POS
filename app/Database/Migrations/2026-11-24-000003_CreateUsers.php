<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateUsers extends Migration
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
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', false, ['ENGINE' => 'InnoDB']);
    }
    public function down()
    {
        $this->assertTarget();
        $this->forge->dropTable('users');
    }
}
