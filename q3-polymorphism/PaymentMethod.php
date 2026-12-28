<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}