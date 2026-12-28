<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $this->lastFour = substr($cardNumber, -4);
    }

    public function getName(): string
    {
        return "Card ending in " . $this->lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}