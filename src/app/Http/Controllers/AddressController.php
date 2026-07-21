<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function edit(Item $item): View|RedirectResponse
    {
        if ($item->purchase()->exists()) {
            return redirect()->route('items.show', $item);
        }

        return view('purchases.address', [
            'item' => $item,
            'user' => auth()->user(),
        ]);
    }

    public function update(AddressRequest $request, Item $item): RedirectResponse
    {
        if ($item->purchase()->exists()) {
            return redirect()->route('items.show', $item);
        }

        $validated = $request->validated();

        $request->user()->update([
            'postal_code' => $validated['postal_code'],
            'address' => $validated['address'],
            'building' => $validated['building'] ?? null,
        ]);

        return redirect()->route('purchases.create', $item);
    }
}
