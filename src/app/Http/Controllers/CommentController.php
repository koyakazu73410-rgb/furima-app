<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Item $item): RedirectResponse
    {
        $validated = $request->validated();

        Comment::create([
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('items.show', $item);
    }
}
