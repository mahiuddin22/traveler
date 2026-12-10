<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        if (ActivityLog::query()->count() > 0) {
            return;
        }

        $arafat = User::query()->where('email', 'arafat@traveler.test')->first();
        $nadia = User::query()->where('email', 'nadia@traveler.test')->first();
        $pkg = Package::query()->orderBy('id')->first();

        if ($arafat) {
            ActivityLog::record('user.login', "{$arafat->name} ({$arafat->email}) logged in at " . now()->subHours(2)->format('Y-m-d H:i:s') . '.', $arafat, 'User', $arafat->id);
            if ($pkg) {
                ActivityLog::record('user.package_view', "{$arafat->name} ({$arafat->email}) viewed package: {$pkg->title}.", $arafat, 'Package', $pkg->id);
            }
            ActivityLog::record('user.time_spent', "{$arafat->name} ({$arafat->email}) stayed 4m 18s on /.", $arafat, 'Page');
        }

        if ($nadia) {
            ActivityLog::record('user.logout', "{$nadia->name} ({$nadia->email}) logged out at " . now()->subHour()->format('Y-m-d H:i:s') . '.', $nadia, 'User', $nadia->id);
        }
    }
}
