<?php

namespace App\Services;

class SchoolGradeService
{
    public static function fromClass(?string $class): ?string
    {
        if ($class === null) {
            return null;
        }

        if (preg_match('/^\s*(?:kelas\s*)?(10|11|12|XII|XI|X)(?:\D|$)/i', $class, $matches) !== 1) {
            return null;
        }

        return match (strtoupper($matches[1])) {
            'X', '10' => '10',
            'XI', '11' => '11',
            'XII', '12' => '12',
        };
    }
}
