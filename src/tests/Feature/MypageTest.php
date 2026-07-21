<?php

use App\Models\Item;
use App\Models\Purchase;
use App\Models\User;

test('a guest cannot view mypage', function () {
    $this->get(route('mypage.index'))
        ->assertRedirect(route('login'));
});

test('a logged in user can view their profile on mypage without profile image', function () {
    $user = User::factory()->create([
        'name' => 'テストユーザー',
        'profile_image' => null,
    ]);

    $this->actingAs($user)
        ->get(route('mypage.index'))
        ->assertOk()
        ->assertSeeText([
            'マイページ',
            'ユーザー名：テストユーザー',
            '画像なし',
        ]);
});

test('a logged in user can view their profile image on mypage', function () {
    $user = User::factory()->create([
        'name' => '画像ユーザー',
        'profile_image' => 'profiles/user.png',
    ]);

    $this->actingAs($user)
        ->get(route('mypage.index'))
        ->assertOk()
        ->assertSee('storage/profiles/user.png')
        ->assertSee('画像ユーザーのプロフィール画像');
});

test('sell tab displays items listed by the logged in user', function () {
    $user = User::factory()->create();
    $buyer = User::factory()->create();
    $otherUser = User::factory()->create();

    $sellingItem = Item::create([
        'user_id' => $user->id,
        'name' => '出品中の商品',
        'description' => '出品中です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    $soldItem = Item::create([
        'user_id' => $user->id,
        'name' => '売却済みの商品',
        'description' => '売却済みです',
        'price' => 2000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $otherUser->id,
        'name' => '他人の商品',
        'description' => '表示されません',
        'price' => 3000,
        'condition' => '良好',
    ]);

    Purchase::create([
        'user_id' => $buyer->id,
        'item_id' => $soldItem->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->get(route('mypage.index', ['page' => 'sell']))
        ->assertOk()
        ->assertSeeText([
            '出品した商品一覧',
            '出品中の商品',
            '1,000',
            '売却済みの商品',
            '2,000',
            'Sold',
        ])
        ->assertDontSeeText('他人の商品');
});

test('buy tab displays items purchased by the logged in user', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $otherBuyer = User::factory()->create();

    $purchasedItem = Item::create([
        'user_id' => $seller->id,
        'name' => '購入した商品',
        'description' => '購入済みです',
        'price' => 4000,
        'condition' => '良好',
    ]);

    $otherPurchasedItem = Item::create([
        'user_id' => $seller->id,
        'name' => '他人が購入した商品',
        'description' => '表示されません',
        'price' => 5000,
        'condition' => '良好',
    ]);

    Purchase::create([
        'user_id' => $buyer->id,
        'item_id' => $purchasedItem->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    Purchase::create([
        'user_id' => $otherBuyer->id,
        'item_id' => $otherPurchasedItem->id,
        'payment_method' => 'コンビニ支払い',
        'postal_code' => '987-6543',
        'address' => '大阪府大阪市',
        'building' => 'サンプルマンション202',
    ]);

    $this->actingAs($buyer)
        ->get(route('mypage.index', ['page' => 'buy']))
        ->assertOk()
        ->assertSeeText([
            '購入した商品一覧',
            '購入した商品',
            '4,000',
            'Sold',
        ])
        ->assertDontSeeText('他人が購入した商品');
});
