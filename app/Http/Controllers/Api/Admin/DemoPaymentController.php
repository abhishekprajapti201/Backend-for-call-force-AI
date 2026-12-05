<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\CreditPackage;
use App\Models\PackagePurchase;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoPaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'credit_package_id' => 'required|exists:credit_packages,id',
            'status' => 'required|in:paid,pending,failed',
        ]);

        $organization = Organization::findOrFail(
            $validated['organization_id']
        );

        $package = CreditPackage::where('status', 'active')
            ->findOrFail($validated['credit_package_id']);

        $purchase = DB::transaction(function () use (
            $organization,
            $package,
            $validated
        ) {
            $purchase = PackagePurchase::create([
                'organization_id' => $organization->id,
                'credit_package_id' => $package->id,
                'amount' => $package->price,
                'currency' => $package->currency,
                'credits' => $package->credits,
                'bonus_credits' => $package->bonus_credits,
                'status' => $validated['status'],
                'stripe_session_id' => null,
                'stripe_payment_intent_id' => null,
                'paid_at' => $validated['status'] === 'paid'
                    ? now()
                    : null,
            ]);

           
            if ($validated['status'] === 'paid') {
                $wallet = Wallet::firstOrCreate(
                    ['organization_id' => $organization->id],
                    ['balance' => 0]
                );

                $wallet = Wallet::whereKey($wallet->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $totalCredits = $package->credits
                    + $package->bonus_credits;

                $wallet->balance += $totalCredits;
                $wallet->save();

                Transaction::create([
                    'organization_id' => $organization->id,
                    'wallet_id' => $wallet->id,
                    'type' => 'credit',
                    'amount' => $totalCredits,
                    'balance_after' => $wallet->balance,
                    'description' => 'Demo Package Purchase #' . $purchase->id,
                    'reference' => 'demo_purchase:' . $purchase->id,
                ]);
            }

            return $purchase;
        });

        return response()->json([
            'message' => 'Demo payment created successfully.',
            'payment' => $purchase,
        ], 201);
    }
}
