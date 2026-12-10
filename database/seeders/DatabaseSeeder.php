<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DestinationSeeder::class,
            PackageSeeder::class,
            TourEventSeeder::class,
            PromoSeeder::class,
            ReviewSeeder::class,
            BookingSeeder::class,
            PreBookingSeeder::class,
            WishlistSeeder::class,
            NewsletterSubscriberSeeder::class,
            LimitedOfferSeeder::class,
            NoticeSeeder::class,
            ExpenseSeeder::class,
            ContactInquirySeeder::class,
            SiteSettingSeeder::class,
            MediaItemSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
