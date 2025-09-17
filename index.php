<?php

/**
 * ============================================================
 * ModThree FSM Demo
 * ============================================================
 *
 * Reviewer Instructions:
 *
 * 1. Ensure PHP 8.0 or higher is installed.
 * 2. Run composer install if you plan to use autoloading:
 *      composer install
 * 3. Execute this demo script to see the FSM in action:
 *      php index.php
 * 4. To run tests (requires phpunit.phar or global PHPUnit):
 *      php phpunit.phar --configuration phpunit.xml
 *    or
 *      vendor/bin/phpunit --configuration phpunit.xml
 *
 * This demo shows how the ModThree FSM calculates modulo 3
 * for binary input strings. You can modify the $binaryStrings
 * array below to test single or multiple cases.
 *
 * ============================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use FSM\ModThree;

echo "=== ModThree FSM Demo ===\n\n";

// -----------------------------------------------------------------------------
// NOTE: The following commented lines are intentionally left here.
// They allow a tester to:
//   - Quickly test a single scenario (e.g., converting decimal to binary).
//   - Validate ModThree::toBinary for quick checks.
//   - Exit early (`die()`) if testing just one case.
// This is on purpose, so reviewers/testers can uncomment as needed.
// -----------------------------------------------------------------------------
//
// echo ModThree::toBinary(21);
// die();
// -----------------------------------------------------------------------------

$binaryStrings = [
    "10101",   // Example test case
    // Additional test cases (uncomment as needed):
     "0", "1", "10", "1101", "1110", "1111",
//     "0000000",
//     "1111111",
//     str_repeat("1010", 10),
//     str_repeat("1", 50),
//     str_repeat("0", 50),
//     str_repeat("10", 10),
//     "1010101010101010101010101010101010",
];

foreach ($binaryStrings as $binary) {
    $decimal = null;
    try {
        $decimal = ModThree::toDecimal($binary);
        $remainder = ModThree::calculate($binary);

        echo sprintf(
            "Binary: %-20s Decimal Value: %-20d Mod 3: %d\n",
            $binary,
            $decimal,
            $remainder
        );
    } catch (\Exception $e) {
        // If conversion failed, show "N/A" for decimal value.
        $decimalOutput = $decimal !== null ? $decimal : 'N/A';
        echo sprintf(
            "Binary: %-20s Decimal Value: %-20s Error: %s\n",
            $binary,
            $decimalOutput,
            $e->getMessage()
        );
    }
}

echo "\n=== Demo complete. === \n";