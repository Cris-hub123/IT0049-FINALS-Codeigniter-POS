<?php
namespace Config;
use CodeIgniter\Config\BaseConfig;
class POS extends BaseConfig
{
    // UI assumption, not an official low-stock requirement.
    public int $lowStockThreshold = 10;
    public int $loginAttemptCapacity = 5;
    public int $loginAttemptWindow = 60;
}
