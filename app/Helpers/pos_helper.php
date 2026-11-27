<?php
function pos_image_url(string $folder, ?string $name): string { return (new \App\Libraries\ImageUploads())->url($folder, $name); }
function pos_money($amount): string { return \App\Libraries\Money::format($amount); }
function pos_stock(int $quantity): array
{
    if ($quantity === 0) return ['out', 'Out of stock'];
    if ($quantity <= config('POS')->lowStockThreshold) return ['low', 'Low stock'];
    return ['ok', 'In stock'];
}

function pos_date(string $date, string $format = 'M j, Y g:i A'): string
{
    return (new DateTimeImmutable($date, new DateTimeZone(config('App')->appTimezone)))->format($format);
}
