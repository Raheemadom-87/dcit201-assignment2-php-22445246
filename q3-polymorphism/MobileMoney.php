<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 3

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $this->phone)) {
            throw new InvalidArgumentException(
                "Invalid phone number '{$this->phone}'. Must be 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
