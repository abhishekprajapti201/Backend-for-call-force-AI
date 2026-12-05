<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditPackage;
use App\Models\Organization;
use App\Models\PackagePurchase;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class PackagePurchaseController extends Controller
{

    public function index(Request $request)
    {
        $query = PackagePurchase::with([
            'organization:id,name',
            'package:id,name,credits,bonus_credits',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhere('stripe_session_id', 'like', "%{$search}%")
                    ->orWhereHas('organization', function ($org) use ($search) {
                        $org->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('package', function ($pkg) use ($search) {
                        $pkg->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        return response()->json(
            $query->latest()->paginate(
                $request->integer('per_page', 10)
            )
        );
    }

    // public function checkout(Request $request)
    // {
    //     $validated = $request->validate([
    //         'organization_id' => 'required|exists:organizations,id',
    //         'credit_package_id' => 'required|exists:credit_packages,id',
    //     ]);

    //     $organization = Organization::findOrFail(
    //         $validated['organization_id']
    //     );

    //     $package = CreditPackage::where('status', 'active')
    //         ->findOrFail($validated['credit_package_id']);

    //     // Price and credits are taken from database, not client input.
    //     $purchase = PackagePurchase::create([
    //         'organization_id' => $organization->id,
    //         'credit_package_id' => $package->id,
    //         'amount' => $package->price,
    //         'currency' => strtolower($package->currency),
    //         'credits' => $package->credits,
    //         'bonus_credits' => $package->bonus_credits,
    //         'status' => 'pending',
    //     ]);

    //     // $stripe = new StripeClient(config('services.stripe.secret'));

    //     try {
    //         $session = $stripe->checkout->sessions->create([
    //             'mode' => 'payment',

    //             'payment_method_types' => ['card'],

    //             'line_items' => [[
    //                 'price_data' => [
    //                     'currency' => strtolower($package->currency),
    //                     'unit_amount' => (int) round(
    //                         $package->price * 100
    //                     ),
    //                     'product_data' => [
    //                         'name' => $package->name,
    //                         'description' => $package->description
    //                             ?? 'Call Force AI Credits',
    //                     ],
    //                 ],
    //                 'quantity' => 1,
    //             ]],

    //             'metadata' => [
    //                 'purchase_id' => (string) $purchase->id,
    //                 'organization_id' => (string) $organization->id,
    //             ],

    //             'success_url' => 'http://localhost:5173/payments/success?session_id={CHECKOUT_SESSION_ID}',
    //             'cancel_url' => 'http://localhost:5173/payments/cancel',
    //         ]);

    //         $purchase->update([
    //             'stripe_session_id' => $session->id,
    //         ]);

    //         return response()->json([
    //             'message' => 'Stripe checkout created',
    //             'checkout_url' => $session->url,
    //             'purchase_id' => $purchase->id,
    //         ]);
    //     } catch (\Throwable $e) {
    //         $purchase->update([
    //             'status' => 'failed',
    //         ]);

    //         report($e);

    //         return response()->json([
    //             'message' => 'Unable to create Stripe checkout session',
    //         ], 500);
    //     }
    // }
}
