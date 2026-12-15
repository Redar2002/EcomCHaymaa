<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class FormatMadTest extends TestCase
{
    public function test_formats_thousands_with_comma_decimals_and_currency(): void
    {
        $this->assertSame("1\u{202F}299,00\u{00A0}MAD", format_mad(1299));
    }

    public function test_formats_strings_and_small_amounts(): void
    {
        $this->assertSame("35,50\u{00A0}MAD", format_mad('35.5'));
        $this->assertSame("0,00\u{00A0}MAD", format_mad(null));
    }

    public function test_can_omit_currency(): void
    {
        $this->assertSame("12\u{202F}345,67", format_mad(12345.67, false));
    }
}
