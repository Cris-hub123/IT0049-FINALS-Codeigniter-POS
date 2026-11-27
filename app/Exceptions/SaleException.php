<?php
namespace App\Exceptions;
use DomainException;
class SaleException extends DomainException
{
    public function __construct(public readonly string $field, string $message) { parent::__construct($message); }
}
