<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class FormatPriceTest extends TestCase
{
    public function test_it_formats_a_price_with_commas_and_a_dollar_sign(): void
    {
        $this->assertSame('$0', format_price(0));
        $this->assertSame('$999', format_price(999));
        $this->assertSame('$12,345', format_price(12345));
        $this->assertSame('$1,000,000', format_price(1000000));
    }
}