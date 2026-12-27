<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
