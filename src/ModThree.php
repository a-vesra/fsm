<?php

declare(strict_types=1);

namespace FSM;

use InvalidArgumentException;
use RuntimeException;

/**
 * Class ModThree
 *
 * Utility class to calculate modulo 3 of a binary string
 * using the generic FiniteStateMachine.
 */
class ModThree
{
    /**
     * Calculate modulo 3 of a binary string.
     *
     * Uses FSM to efficiently compute remainder.
     *
     * @param string $binary Binary string (e.g., "10101")
     * @return int Remainder (0, 1, 2)
     */
    public static function calculate(string $binary): int
    {
        $states = ['S0', 'S1', 'S2'];
        $inputs = [0, 1];
        $initialState = 'S0';
        $finalStates = $states;

        $transitions = [
            'S0' => [0 => 'S0', 1 => 'S1'],
            'S1' => [0 => 'S2', 1 => 'S0'],
            'S2' => [0 => 'S1', 1 => 'S2'],
        ];

        $fsm = new FiniteStateMachine($states, $inputs, $initialState, $finalStates, $transitions);
        $fsm->process($binary);

        return match ($fsm->getCurrentState()) {
            'S0' => 0,
            'S1' => 1,
            'S2' => 2,
            default => throw new RuntimeException("Unexpected final state"),
        };
    }

    /**
     * Convert binary string to decimal integer.
     *
     * @param string $binary Binary string of 0/1 characters
     * @return int Decimal value
     *
     * @throws InvalidArgumentException if invalid binary
     */
    public static function toDecimal(string $binary): int
    {
        if ($binary === '') {
            throw new InvalidArgumentException("Binary string cannot be empty");
        }
        if (!preg_match('/^[01]+$/', $binary)) {
            throw new InvalidArgumentException("Invalid binary string: {$binary}");
        }
        // For exact integer precision, keep binary strings ≤ 63 bits on 64-bit PHP, otherwise bindec would error
        if (strlen($binary) > 63) {
            throw new InvalidArgumentException("Binary string too long for PHP integer conversion");
        }

        return bindec($binary);
    }

    /**
     * Convert decimal integer to binary string.
     *
     * Useful for testing or interpreting FSM results.
     *
     * @param int $decimal Decimal integer >= 0
     * @return string Binary string
     *
     * @throws InvalidArgumentException if negative
     */
    public static function toBinary(int $decimal): string
    {
        if ($decimal < 0) {
            throw new InvalidArgumentException("Decimal must be non-negative: $decimal");
        }
        return decbin($decimal);
    }
}
