<?php
namespace App\Libraries;
use InvalidArgumentException;
class Money
{
    public const MAX_CENTS = 9999999999; // DECIMAL(10,2).
    public static function cents(string $amount): int
    {
        if (! preg_match('/^([0-9]{1,8})(?:\.([0-9]{1,2}))?$/D', $amount, $parts)) throw new InvalidArgumentException('Invalid monetary amount.');
        return (int) $parts[1] * 100 + (int) str_pad($parts[2] ?? '', 2, '0');
    }
    public static function decimal(int $cents): string
    {
        if ($cents < 0 || $cents > self::MAX_CENTS) throw new InvalidArgumentException('Total exceeds the supported amount.');
        return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
    public static function format($amount): string
    {
        if (! preg_match('/^(-?)([0-9]+)(?:\.([0-9]{1,2}))?$/D', (string) $amount, $parts)) throw new InvalidArgumentException('Invalid monetary display amount.');
        return '₱' . $parts[1] . preg_replace('/\B(?=([0-9]{3})+(?![0-9]))/', ',', $parts[2]) . '.' . str_pad($parts[3] ?? '', 2, '0');
    }
}
