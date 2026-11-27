<?php
namespace App\Commands;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;
class ProvisionStaff extends BaseCommand
{
    protected $group = 'POS';
    protected $name = 'pos:provision-staff';
    protected $description = 'Provision the first staff account from temporary environment values and a password hash.';
    public function run(array $params)
    {
        $db = Database::connect();
        if ($db->getDatabase() !== 'pos_system_db') {
            throw new \RuntimeException('Provisioning requires pos_system_db.');
        }
        if ($db->table('users')->countAllResults() !== 0) {
            throw new \RuntimeException('Initial provisioning is allowed only when users is empty.');
        }
        $username = trim((string) getenv('POS_STAFF_USERNAME'));
        $fullName = trim((string) getenv('POS_STAFF_FULL_NAME'));
        $hash = (string) getenv('POS_STAFF_PASSWORD_HASH');
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/D', $username) || $fullName === '' || mb_strlen($fullName) > 100
            || (password_get_info($hash)['algoName'] ?? 'unknown') === 'unknown') {
            throw new \RuntimeException('Use tools/provision-staff.ps1 to supply valid initial staff details and a password hash.');
        }
        $db->table('users')->insert(['username' => $username, 'full_name' => $fullName,
            'password' => $hash, 'created_at' => date('Y-m-d H:i:s')]);
        CLI::write('Initial staff account provisioned. No credentials are printed.', 'green');
    }
}
