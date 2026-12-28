<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 3

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        // Strip spaces or dashes before grabbing the last 4 digits
        $digitsOnly = preg_replace('/\D/', '', $cardNumber);
        $this->lastFour = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return "Card ending in {$this->lastFour}";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
