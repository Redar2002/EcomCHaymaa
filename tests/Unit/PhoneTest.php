<?php

namespace Tests\Unit;

use App\Support\Phone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public static function validNumbers(): array
    {
        return [
            ['0612345678', '0612345678'],
            ['06 12 34 56 78', '0612345678'],
            ['+212 6 12 34 56 78', '0612345678'],
            ['00212712345678', '0712345678'],
            ['05.22.12.34.56', '0522123456'],
        ];
    }

    #[DataProvider('validNumbers')]
    public function test_normalizes_moroccan_numbers(string $input, string $expected): void
    {
        $this->assertSame($expected, Phone::normalize($input));
    }

    public function test_rejects_invalid_numbers(): void
    {
        foreach (['0812345678', '061234', '+33612345678', 'abc', ''] as $bad) {
            $this->assertNull(Phone::normalize($bad), $bad);
        }
    }

    public function test_formats_for_display_and_whatsapp(): void
    {
        $this->assertSame('06 12 34 56 78', Phone::format('+212612345678'));
        $this->assertSame('+212612345678', Phone::toInternational('0612345678'));
    }
}
