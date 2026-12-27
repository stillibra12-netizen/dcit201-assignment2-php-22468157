<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
