<?php
namespace App\Controllers;
class Products extends ManagementController
{
    protected string $section = 'products';
    protected string $singular = 'product';
    protected string $modelClass = \App\Models\ProductModel::class;
    protected array $fields = ['name' => ['label' => 'Product name', 'rules' => 'required|max_length[100]', 'type' => 'text', 'max' => 100], 'price' => ['label' => 'Price (₱)', 'rules' => 'required|regex_match[/^[0-9]{1,8}(\\.[0-9]{1,2})?$/D]', 'type' => 'text', 'max' => 11], 'stock_quantity' => ['label' => 'Stock quantity', 'rules' => 'required|regex_match[/^[0-9]{1,10}$/D]|less_than_equal_to[2147483647]', 'type' => 'number', 'max' => 10]];
    protected ?string $imageField = 'image';
    protected ?string $imageFolder = 'products';
}
