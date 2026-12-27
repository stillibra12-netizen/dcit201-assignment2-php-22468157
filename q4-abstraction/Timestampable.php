<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
