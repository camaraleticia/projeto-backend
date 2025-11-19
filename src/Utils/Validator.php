<?php
namespace Src\Utils;

class Validator {
    public static function requireFields(array $data, array $fields): array {
        $missing = [];
        foreach ($fields as $f) {
            if (!isset($data[$f]) || $data[$f] === '') {
                $missing[] = $f;
            }
        }
        return $missing;
    }

    public static function isValidYear($year): bool {
        return is_int($year) && $year > 0 && $year <= (int) date('Y');
    }
}