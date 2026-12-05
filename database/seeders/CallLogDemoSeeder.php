<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\CallLog;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class CallLogDemoSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::with('agents')->get();

        if ($organizations->isEmpty()) {
            $this->command->error('Please create organizations first.');
            return;
        }

        $statuses = ['completed', 'failed', 'no_answer'];
        $callTypes = ['inbound', 'outbound'];

        for ($i = 1; $i <= 200; $i++) {
            $organization = $organizations->random();

            $agent = $organization->agents->isNotEmpty()
                ? $organization->agents->random()
                : null;

            $status = fake()->randomElement($statuses);

            $duration = $status === 'completed'
                ? fake()->numberBetween(20, 600)
                : 0;

            $companyCost = $status === 'completed'
                ? round($duration * 0.15, 2)
                : 0;

            $chargedAmount = $status === 'completed'
                ? round($duration * 0.25, 2)
                : 0;

            CallLog::create([
                'organization_id' => $organization->id,
                'agent_id' => $agent?->id,
                'call_id' => 'DEMO-CALL-' . uniqid(),
                'phone_number' => '+91' . fake()->numerify('##########'),
                'call_type' => fake()->randomElement($callTypes),
                'status' => $status,
                'duration' => $duration,
                'company_cost' => $companyCost,
                'charged_amount' => $chargedAmount,
                'profit' => round(
                    $chargedAmount - $companyCost,
                    2
                ),
                'called_at' => fake()->dateTimeBetween(
                    '-30 days',
                    'now'
                ),
            ]);
        }

        $this->command->info('200 demo call logs created successfully!');
    }
}