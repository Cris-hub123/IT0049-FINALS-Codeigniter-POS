<?php
namespace App\Models;
class UserModel extends ManagementModel
{
    protected $table = 'users';
    protected $allowedFields = ['username', 'full_name', 'password', 'avatar', 'created_at'];
    protected array $publicColumns = ['id', 'username', 'full_name', 'avatar', 'created_at'];
    protected array $searchColumns = ['full_name', 'username'];
    protected string $salesKey = 'sold_by';

    public function usernameExists(string $username, ?int $exceptId): bool
    {
        $this->where('username', $username);
        if ($exceptId !== null) $this->where('id !=', $exceptId);
        return $this->countAllResults() > 0;
    }
}
