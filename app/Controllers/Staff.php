<?php
namespace App\Controllers;
class Staff extends ManagementController
{
    protected string $section = 'staff';
    protected string $singular = 'staff member';
    protected string $modelClass = \App\Models\UserModel::class;
    protected array $fields = ['full_name' => ['label' => 'Full name', 'rules' => 'required|max_length[100]', 'type' => 'text', 'max' => 100], 'username' => ['label' => 'Username', 'rules' => 'required|min_length[3]|max_length[50]|regex_match[/^[A-Za-z0-9_.-]+$/D]', 'type' => 'text', 'max' => 50], 'password' => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]', 'type' => 'password', 'max' => 72]];
    protected ?string $imageField = 'avatar';
    protected ?string $imageFolder = 'avatars';
}
