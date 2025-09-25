<?php

namespace App\Helpers;

class SalaryHelper
{
    /**
     * Format salary consistently across the application
     * 
     * @param string|int|float $salary
     * @return string
     */
    public static function format($salary): string
    {
        if (empty($salary)) {
            return 'Rp 0';
        }
        
        // Clean any existing formatting (remove dots, commas, spaces, etc.)
        $cleanSalary = preg_replace('/\D/', '', $salary);
        
        // Convert to float and format
        $numericSalary = (float) $cleanSalary;
        
        return 'Rp ' . number_format($numericSalary, 0, ',', '.');
    }
    
    /**
     * Get raw numeric value from formatted salary
     * 
     * @param string $salary
     * @return int
     */
    public static function toNumeric($salary): int
    {
        return (int) preg_replace('/\D/', '', $salary);
    }
}
