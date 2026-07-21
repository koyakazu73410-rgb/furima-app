<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MypageController extends Controller
{
    public function index(Request $request): View
    {
        $page = $request->query('page', 'sell');
        $user = $request->user();

        $sellItems = $user->items()
            ->with('purchase')
            ->get();

        $buyItems = $user->purchases()
            ->with('item.purchase')
            ->get()
            ->pluck('item');

        return view('mypage.index', compact('user', 'page', 'sellItems', 'buyItems'));
    }
}
