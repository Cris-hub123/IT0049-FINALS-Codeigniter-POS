<?php
namespace App\Models;
class CustomerModel extends ManagementModel
{
    protected $table = 'customers';
    protected $allowedFields = ['full_name', 'email', 'phone', 'created_at'];
    protected array $publicColumns = ['id', 'full_name', 'email', 'phone', 'created_at'];
    protected array $searchColumns = ['full_name', 'email', 'phone'];
    protected string $salesKey = 'customer_id';
}
