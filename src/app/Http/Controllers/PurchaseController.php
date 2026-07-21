<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Item;
use App\Models\Purchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function create(Item $item): View|RedirectResponse
    {
        $item->load('purchase');

        if ($item->purchase || $item->user_id === auth()->id()) {
            return redirect()->route('items.show', $item);
        }

        return view('purchases.create', [
            'item' => $item,
            'user' => auth()->user(),
        ]);
    }

    public function store(PurchaseRequest $request, Item $item): RedirectResponse
    {
        if ($item->purchase()->exists() || $item->user_id === $request->user()->id) {
            return redirect()->route('items.index');
        }

        $validated = $request->validated();
        $stripeSecret = config('services.stripe.secret');

        if (! $stripeSecret) {
            return back()
                ->withInput()
                ->withErrors(['payment_method' => 'Stripeの秘密鍵が設定されていません。']);
        }

        $paymentMethodType = $validated['payment_method'] === 'カード支払い' ? 'card' : 'konbini';

        $response = Http::asForm()
            ->withToken($stripeSecret)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'payment_method_types' => [$paymentMethodType],
                'success_url' => route('purchases.success', $item) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('purchases.cancel', $item),
                'client_reference_id' => $request->user()->id . ':' . $item->id,
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'jpy',
                        'product_data' => [
                            'name' => $item->name,
                        ],
                        'unit_amount' => $item->price,
                    ],
                    'quantity' => 1,
                ]],
                'metadata' => [
                    'user_id' => (string) $request->user()->id,
                    'item_id' => (string) $item->id,
                    'payment_method' => $validated['payment_method'],
                ],
            ]);

        if ($response->failed() || ! $response->json('url') || ! $response->json('id')) {
            return back()
                ->withInput()
                ->withErrors(['payment_method' => '決済画面の作成に失敗しました。']);
        }

        $request->session()->put($this->pendingSessionKey($item), [
            'stripe_session_id' => $response->json('id'),
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
            'payment_method' => $validated['payment_method'],
            'postal_code' => $validated['postal_code'],
            'address' => $validated['address'],
            'building' => $validated['building'] ?? null,
        ]);

        return redirect()->away($response->json('url'));
    }

    public function success(Request $request, Item $item): RedirectResponse
    {
        $pending = $request->session()->get($this->pendingSessionKey($item));
        $sessionId = $request->query('session_id');

        if (
            ! $pending ||
            ! $sessionId ||
            $pending['stripe_session_id'] !== $sessionId ||
            (int) $pending['user_id'] !== $request->user()->id ||
            (int) $pending['item_id'] !== $item->id ||
            $item->user_id === $request->user()->id ||
            $item->purchase()->exists()
        ) {
            return redirect()->route('purchases.create', $item);
        }

        $response = Http::withToken(config('services.stripe.secret'))
            ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

        if ($response->failed() || $response->json('payment_status') !== 'paid') {
            return redirect()->route('purchases.create', $item);
        }

        DB::transaction(function () use ($pending, $item) {
            if ($item->purchase()->lockForUpdate()->exists()) {
                return;
            }

            Purchase::create([
                'user_id' => $pending['user_id'],
                'item_id' => $pending['item_id'],
                'payment_method' => $pending['payment_method'],
                'postal_code' => $pending['postal_code'],
                'address' => $pending['address'],
                'building' => $pending['building'],
            ]);
        });

        $request->session()->forget($this->pendingSessionKey($item));

        return redirect()->route('items.index');
    }

    public function cancel(Request $request, Item $item): RedirectResponse
    {
        $request->session()->forget($this->pendingSessionKey($item));

        return redirect()->route('purchases.create', $item);
    }

    private function pendingSessionKey(Item $item): string
    {
        return 'purchase.pending.' . $item->id;
    }
}
