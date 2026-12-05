<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\CreditPackage;
use App\Models\PackagePurchase;
use Illuminate\Database\Seeder;

class PaymentDemoSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::all();
        $packages = CreditPackage::all();

        if ($organizations->isEmpty() || $packages->isEmpty()) {
            $this->command->warn(
                'Please create organizations and packages first.'
            );
            return;
        }

        $statuses = ['paid', 'pending', 'failed'];

        for ($i = 1; $i <= 50; $i++) {
            $organization = $organizations->random();
            $package = $packages->random();
            $status = $statuses[array_rand($statuses)];

            PackagePurchase::create([
                'organization_id' => $organization->id,
                'credit_package_id' => $package->id,
                'amount' => $package->price,
                'currency' => $package->currency,
                'credits' => $package->credits,
                'bonus_credits' => $package->bonus_credits,
                'status' => $status,
                'stripe_session_id' => null,
                'stripe_payment_intent_id' => null,
                'paid_at' => $status === 'paid'
                    ? now()->subDays(rand(1, 30))
                    : null,
            ]);
        }

        $this->command->info('50 Dummy Payments Created Successfully!');
    }
}
