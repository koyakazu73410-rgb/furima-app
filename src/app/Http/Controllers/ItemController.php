<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExhibitionRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::with('user', 'categories', 'purchase');
        $keyword = $request->query('keyword');

        if ($request->query('tab') === 'mylist') {
            if (! auth()->check()) {
                $items = collect();

                return view('items.index', compact('items'));
            }

            $items->whereHas('likes', function ($query) {
                $query->where('user_id', auth()->id());
            });
        } elseif (auth()->check()) {
            $items->where('user_id', '!=', auth()->id());
        }

        if ($keyword) {
            $items->where('name', 'like', '%' . $keyword . '%');
        }

        $items = $items->get();

        return view('items.index', compact('items'));
    }

    public function create(): View
    {
        $categoryOrder = [
            'ファッション',
            '家電',
            'インテリア',
            'レディース',
            'メンズ',
            'コスメ',
            '本',
            'ゲーム',
            'スポーツ',
            'キッチン',
            'ハンドメイド',
            'アクセサリー',
            'おもちゃ',
            'ベビー・キッズ',
        ];

        $categories = Category::all()
            ->sortBy(function (Category $category) use ($categoryOrder) {
                $position = array_search($category->name, $categoryOrder, true);

                return $position === false ? PHP_INT_MAX : $position;
            })
            ->values();

        return view('items.create', compact('categories'));
    }

    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = $request->file('image')->store('items', 'public');

        $item = Item::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'image' => 'storage/' . $imagePath,
            'condition' => $validated['condition'],
        ]);

        $item->categories()->attach($validated['categories']);

        return redirect()->route('mypage.index', ['page' => 'sell']);
    }

    public function show(Item $item): View
    {
        $item->load('user', 'categories', 'comments.user', 'likes', 'purchase');

        return view('items.show', compact('item'));
    }
}
