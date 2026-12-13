<?php

namespace App\Support;

/**
 * Builds student IDs from one configurable rule set (config/student_id.php).
 * Every place that needs a student ID must call this class - never format one
 * by hand.
 */
class StudentId
{
    public static function yearPart(int $yearLevel): string
    {
        $base = (int) config('student_id.base_year', 2026);
        return (string) ($base - max(0, $yearLevel - 1));
    }

    public static function deptCode(string $deptCode): string
    {
        $codes = config('student_id.dept_codes', []);
        return (string) ($codes[strtoupper($deptCode)] ?? '00');
    }

    /**
     * @param string $deptCode  Department code (CS, ENG, BUS)
     * @param int    $yearLevel 1..5
     * @param int    $serial    Running number inside that department + year
     */
    public static function make(string $deptCode, int $yearLevel, int $serial): string
    {
        $scheme = config('student_id.scheme', 'standard');
        $year   = self::yearPart($yearLevel);
        $digits = (int) config('student_id.serial_digits', 3);
        $start  = (int) config('student_id.serial_start', 1);
        $n      = max(0, $serial - $start);

        switch ($scheme) {
            case 'compact':
                // YYYY + DD + N  (7 digits)
                return $year . self::deptCode($deptCode) . $n;

            case 'block':
                // YYYY + NNN taken from the department's own block
                $blocks = config('student_id.block_start', []);
                $base = (int) ($blocks[strtoupper($deptCode)] ?? 0);
                return $year . str_pad((string) ($base + $n), 3, '0', STR_PAD_LEFT);

            case 'standard':
            default:
                // YYYY + DD + NNN  (9 digits)
                return $year . self::deptCode($deptCode) . str_pad((string) ($n + 1), $digits, '0', STR_PAD_LEFT);
        }
    }

    /** Username for a student account, derived from the student ID. */
    public static function username(string $studentId): string
    {
        return 's' . $studentId;
    }
}
