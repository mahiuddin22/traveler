<?php

namespace Database\Seeders;

use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContactInquirySeeder extends Seeder
{
    public function run(): void
    {
        if (ContactInquiry::query()->count() > 0) {
            return;
        }

        $arafat = User::query()->where('email', 'arafat@traveler.test')->first();

        ContactInquiry::create([
            'user_id' => $arafat?->id,
            'name' => 'Arafat Rahman',
            'email' => 'arafat@traveler.test',
            'phone' => '+8801700000002',
            'destination_interest' => 'Bandarban Trails',
            'travel_date' => now()->addDays(25)->toDateString(),
            'group_size' => 6,
            'budget_range' => '৳8,000 - ৳12,000 / person',
            'subject' => 'Custom Corporate Retreat Inquiry',
            'message' => 'Looking for a 4-day guided Bandarban trip for a team of 6 with private transport.',
            'status' => 'new',
        ]);
    }
}
