<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    public function run(): void
    {
        $arafat = User::query()->where('email', 'arafat@traveler.test')->first();
        $nadia = User::query()->where('email', 'nadia@traveler.test')->first();
        $packages = Package::query()->orderBy('id')->get();

        if ($arafat && $packages->count() >= 2) {
            Wishlist::query()->firstOrCreate(['user_id' => $arafat->id, 'package_id' => $packages[1]->id]);
        }
        if ($nadia && $packages->count() >= 4) {
            Wishlist::query()->firstOrCreate(['user_id' => $nadia->id, 'package_id' => $packages[3]->id]);
        }
    }
}
