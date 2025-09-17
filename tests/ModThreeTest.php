<?php

declare(strict_types=1);

namespace FSM\Tests;

use FSM\ModThree;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the ModThree FSM calculator.
 */
class ModThreeTest extends TestCase
{
    public function testBasicCases(): void
    {
        $this->assertEquals(0, ModThree::calculate("0"));      // 0  % 3 = 0
        $this->assertEquals(1, ModThree::calculate("1"));      // 1  % 3 = 1
        $this->assertEquals(2, ModThree::calculate("10"));     // 2  % 3 = 2
        $this->assertEquals(0, ModThree::calculate("11"));     // 3  % 3 = 0
        $this->assertEquals(0, ModThree::calculate("110"));    // 6  % 3 = 0
        $this->assertEquals(1, ModThree::calculate("1010"));   // 10 % 3 = 1
        $this->assertEquals(1, ModThree::calculate("1101"));   // 13 % 3 = 1
        $this->assertEquals(2, ModThree::calculate("1110"));   // 14 % 3 = 2
        $this->assertEquals(0, ModThree::calculate("1111"));   // 15 % 3 = 0
    }

    public function testEdgeCases(): void
    {
        $this->assertEquals(0, ModThree::calculate(str_repeat("0", 50)));
        $this->assertEquals(0, ModThree::calculate(str_repeat("1", 50)));
        $this->assertEquals(2, ModThree::calculate(str_repeat("10", 10)));
    }

    public function testSumEqualsThree(): void
    {
        $pattern = "10101";
        $longPattern = str_repeat($pattern, 20);
        $this->assertEquals(0, ModThree::calculate($longPattern));
    }

    public function testSingleInvalidInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ModThree::calculate("10201");
    }

    public function testInvalidBinaryInputs(): void
    {
        $invalidInputs = [
            "-101",
            "10201",
            "10.1",
            "abc",
            ""
        ];

        foreach ($invalidInputs as $input) {
            try {
                ModThree::calculate($input);
                $this->fail("Expected InvalidArgumentException for input: " . var_export($input, true));
            } catch (\Exception $e) {
                $this->assertInstanceOf(InvalidArgumentException::class, $e);
            }
        }
    }

    public function testToDecimal(): void
    {
        // Valid conversions
        $this->assertEquals(0, ModThree::toDecimal("0"));
        $this->assertEquals(1, ModThree::toDecimal("1"));
        $this->assertEquals(2, ModThree::toDecimal("10"));
        $this->assertEquals(5, ModThree::toDecimal("101"));
        $this->assertEquals(15, ModThree::toDecimal("1111"));

        // Edge case near limit (63 bits)
        $binary63 = str_repeat("1", 63); // max allowed
        $this->assertIsInt(ModThree::toDecimal($binary63));

        // Invalid cases
        $invalidInputs = ["", "2", "abc", "-101", "10.1", str_repeat("1", 64)];
        foreach ($invalidInputs as $input) {
            try {
                ModThree::toDecimal($input);
                $this->fail("Expected InvalidArgumentException for input: " . var_export($input, true));
            } catch (\InvalidArgumentException $e) {
                $this->assertInstanceOf(\InvalidArgumentException::class, $e);
            }
        }
    }
}
