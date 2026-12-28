<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 4

interface Exportable
{
    public function export(array $rows): string;
    
    public function getFileExtension(): string;
}