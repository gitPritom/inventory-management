<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\Calculator;

class CalculatorTest extends TestCase
{
    protected $calc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calc = new Calculator;
    }

    public function test_add_function()
    {
        $result = $this->calc->add(5, 3);

        $this->assertEquals(8, $result);
    }

    public function test_divide_function()
    {
        $result = $this->calc->divide(4, 1);

        $this->assertEquals(3, $result);
    }
}
