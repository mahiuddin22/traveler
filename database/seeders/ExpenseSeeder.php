<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        if (Expense::query()->count() > 0) {
            return;
        }

        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $packages = Package::query()->orderBy('id')->get();

        if ($packages->count() >= 2) {
            Expense::create([
                'package_id' => $packages[0]->id,
                'title' => 'AC Coach & Chander Gari Charter (Batch #12)',
                'category' => 'transport',
                'amount' => 4200,
                'expense_date' => now()->subDays(3)->toDateString(),
                'notes' => 'Round-trip transport advance for Sajek group.',
                'created_by' => $admin?->id,
            ]);
            Expense::create([
                'package_id' => $packages[1]->id,
                'title' => 'Inani Resort Room Block Deposit',
                'category' => 'hotel',
                'amount' => 6800,
                'expense_date' => now()->subDays(1)->toDateString(),
                'notes' => 'Ocean-view suite reservation.',
                'created_by' => $admin?->id,
            ]);
        }
    }
}
