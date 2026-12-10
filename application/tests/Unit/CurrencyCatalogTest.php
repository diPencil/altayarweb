<?php

namespace Tests\Unit;

use App\Models\Invoice;
use App\Support\CurrencyCatalog;
use PHPUnit\Framework\TestCase;

class CurrencyCatalogTest extends TestCase
{
    public function test_it_exposes_the_five_supported_currencies(): void
    {
        $this->assertSame(['USD', 'SAR', 'EGP', 'EUR', 'AED'], CurrencyCatalog::codes());
        $this->assertSame(CurrencyCatalog::SYMBOLS, Invoice::CURRENCIES);
    }

    public function test_currency_checks_are_case_insensitive(): void
    {
        $this->assertTrue(CurrencyCatalog::supports('aed'));
        $this->assertTrue(CurrencyCatalog::supports(' AED '));
        $this->assertFalse(CurrencyCatalog::supports('GBP'));
    }
}
