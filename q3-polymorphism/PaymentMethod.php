<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
