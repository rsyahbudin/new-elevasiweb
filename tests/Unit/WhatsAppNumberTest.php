<?php

namespace Tests\Unit;

use App\Support\WhatsAppNumber;
use PHPUnit\Framework\TestCase;

class WhatsAppNumberTest extends TestCase
{
    public function test_normalizes_common_indonesian_formats(): void
    {
        $this->assertSame('6281234567890', WhatsAppNumber::toE164Digits('081234567890'));
        $this->assertSame('6281234567890', WhatsAppNumber::toE164Digits('81234567890'));
        $this->assertSame('6281234567890', WhatsAppNumber::toE164Digits('+62 812-3456-7890'));
        $this->assertSame('6281234567890', WhatsAppNumber::toE164Digits('6281234567890'));
    }

    public function test_display_and_local_input(): void
    {
        $this->assertSame('+6281234567890', WhatsAppNumber::toDisplay('081234567890'));
        $this->assertSame('81234567890', WhatsAppNumber::toLocalInput('6281234567890'));
        $this->assertSame('81234567890', WhatsAppNumber::toLocalInput('+62 812 3456 7890'));
    }

    public function test_validation(): void
    {
        $this->assertTrue(WhatsAppNumber::isValid('81234567890'));
        $this->assertTrue(WhatsAppNumber::isValid('081234567890'));
        $this->assertFalse(WhatsAppNumber::isValid('71234567890'));
        $this->assertFalse(WhatsAppNumber::isValid('62'));
        $this->assertFalse(WhatsAppNumber::isValid(''));
    }
}
