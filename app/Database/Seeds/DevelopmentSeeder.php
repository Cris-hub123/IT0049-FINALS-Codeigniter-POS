<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class DevelopmentSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->getDatabase() !== 'pos_system_db' || ENVIRONMENT !== 'development') {
            throw new \RuntimeException('Development seeder requires development and pos_system_db.');
        }
    }
}
