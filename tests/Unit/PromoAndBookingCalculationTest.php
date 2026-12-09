<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Promo;
use PHPUnit\Framework\TestCase;

class PromoAndBookingCalculationTest extends TestCase
{
    public function test_promo_code_is_normalized_to_uppercase(): void
    {
        $promo = new Promo(['code' => '  welcome10  ']);

        $this->assertSame('WELCOME10', $promo->code);
    }

    public function test_percent_promo_calculates_discount_accurately(): void
    {
        $promo = new Promo([
            'code' => 'WELCOME10',
            'discount_type' => Promo::TYPE_PERCENT,
            'discount_value' => 10,
            'is_active' => true,
        ]);

        $this->assertSame(1300.0, $promo->calculateDiscount(13000.0));
    }

    public function test_fixed_bdt_promo_never_exceeds_subtotal(): void
    {
        $promo = new Promo([
            'code' => 'BIG5000',
            'discount_type' => Promo::TYPE_FIXED_BDT,
            'discount_value' => 5000,
            'is_active' => true,
        ]);

        $this->assertSame(3200.0, $promo->calculateDiscount(3200.0));
    }

    public function test_booking_final_total_is_never_negative(): void
    {
        $this->assertSame(11700.0, Booking::computeFinalTotal(6500.0, 2, 1300.0));
        $this->assertSame(0.0, Booking::computeFinalTotal(1000.0, 1, 2500.0));
    }
}
