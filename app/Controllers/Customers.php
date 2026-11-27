<?php
namespace App\Controllers;
class Customers extends ManagementController
{
    protected string $section = 'customers';
    protected string $singular = 'customer';
    protected string $modelClass = \App\Models\CustomerModel::class;
    protected array $fields = ['full_name' => ['label' => 'Full name', 'rules' => 'required|max_length[100]', 'type' => 'text', 'max' => 100], 'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]', 'type' => 'email', 'max' => 100], 'phone' => ['label' => 'Phone (optional)', 'rules' => 'permit_empty|max_length[20]', 'type' => 'tel', 'max' => 20]];
    protected ?string $imageField = null;
    protected ?string $imageFolder = null;
}
