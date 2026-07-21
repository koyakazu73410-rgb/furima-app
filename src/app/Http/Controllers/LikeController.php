<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Like;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request, Item $item): RedirectResponse
    {
        Like::firstOrCreate([
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
        ]);

        return redirect()->route('items.show', $item);
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        Like::where('user_id', $request->user()->id)
            ->where('item_id', $item->id)
            ->delete();

        return redirect()->route('items.show', $item);
    }
}
