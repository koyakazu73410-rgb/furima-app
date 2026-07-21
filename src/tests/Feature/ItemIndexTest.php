<?php

use App\Models\Item;
use App\Models\Like;
use App\Models\Purchase;
use App\Models\User;

test('a guest can view all items on the item index page', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => 'ゲストにも見える商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSeeText('ゲストにも見える商品');
});

test('the item index page displays item images when image url is set', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => '画像あり商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
        'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/images/sample-item.jpg',
    ]);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSee('<img src="https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/images/sample-item.jpg"', false)
        ->assertSee('画像あり商品の商品画像');
});

test('the item index page displays no image text when local image path does not exist', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => 'storage画像商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
        'image' => 'storage/items/uploaded-image.png',
    ]);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSeeText('No image')
        ->assertDontSee('storage画像商品の商品画像')
        ->assertDontSee('/storage/items/uploaded-image.png')
        ->assertSeeText('storage画像商品');
});

test('the item index page displays no image text when item image is not set', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => '画像なし商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
        'image' => null,
    ]);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSeeText('No image')
        ->assertDontSee('画像なし商品の商品画像');
});

test('a logged in user does not see their own listed items on the item index page', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Item::create([
        'user_id' => $user->id,
        'name' => '自分が出品した商品',
        'description' => '表示されない商品です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $otherUser->id,
        'name' => '他人が出品した商品',
        'description' => '表示される商品です',
        'price' => 2000,
        'condition' => '良好',
    ]);

    $this->actingAs($user)
        ->get(route('items.index'))
        ->assertOk()
        ->assertDontSeeText('自分が出品した商品')
        ->assertSeeText('他人が出品した商品');
});

test('the header search form can search by item name and keeps mylist tab state', function () {
    $this->get(route('items.index', ['tab' => 'mylist', 'keyword' => '腕時計']))
        ->assertOk()
        ->assertSee('action="' . route('items.index') . '"', false)
        ->assertSee('name="keyword"', false)
        ->assertSee('value="腕時計"', false)
        ->assertSee('name="tab"', false)
        ->assertSee('value="mylist"', false);
});

test('a guest sees no items on the mylist tab', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => '未ログインのマイリストには出ない商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    $this->get(route('items.index', ['tab' => 'mylist']))
        ->assertOk()
        ->assertSeeText('商品がありません。')
        ->assertDontSeeText('未ログインのマイリストには出ない商品');
});

test('the mylist tab displays only items liked by the logged in user', function () {
    $user = User::factory()->create();
    $seller = User::factory()->create();

    $likedItem = Item::create([
        'user_id' => $seller->id,
        'name' => 'いいねした商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $seller->id,
        'name' => 'いいねしていない商品',
        'description' => '商品の説明です',
        'price' => 2000,
        'condition' => '良好',
    ]);

    Like::create([
        'user_id' => $user->id,
        'item_id' => $likedItem->id,
    ]);

    $this->actingAs($user)
        ->get(route('items.index', ['tab' => 'mylist']))
        ->assertOk()
        ->assertSeeText('いいねした商品')
        ->assertDontSeeText('いいねしていない商品');
});

test('a purchased item is displayed as sold on the mylist tab', function () {
    $user = User::factory()->create();
    $seller = User::factory()->create();

    $likedItem = Item::create([
        'user_id' => $seller->id,
        'name' => '購入済みのいいね商品',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    Like::create([
        'user_id' => $user->id,
        'item_id' => $likedItem->id,
    ]);

    Purchase::create([
        'user_id' => $user->id,
        'item_id' => $likedItem->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->get(route('items.index', ['tab' => 'mylist']))
        ->assertOk()
        ->assertSeeText('購入済みのいいね商品')
        ->assertSeeText('Sold');
});

test('items can be searched by partial item name on the item index page', function () {
    $user = User::factory()->create();
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $user->id,
        'name' => '自分の腕時計',
        'description' => '表示されない商品です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $seller->id,
        'name' => '高級腕時計',
        'description' => '検索で表示される商品です',
        'price' => 2000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $seller->id,
        'name' => 'レザーバッグ',
        'description' => '検索で表示されない商品です',
        'price' => 3000,
        'condition' => '良好',
    ]);

    $this->actingAs($user)
        ->get(route('items.index', ['keyword' => '腕時計']))
        ->assertOk()
        ->assertSeeText('高級腕時計')
        ->assertDontSeeText('自分の腕時計')
        ->assertDontSeeText('レザーバッグ');
});

test('liked items can be searched by partial item name on the mylist tab', function () {
    $user = User::factory()->create();
    $seller = User::factory()->create();

    $matchedLikedItem = Item::create([
        'user_id' => $seller->id,
        'name' => 'いいねした腕時計',
        'description' => '検索で表示される商品です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    $unmatchedLikedItem = Item::create([
        'user_id' => $seller->id,
        'name' => 'いいねしたバッグ',
        'description' => '検索で表示されない商品です',
        'price' => 2000,
        'condition' => '良好',
    ]);

    Item::create([
        'user_id' => $seller->id,
        'name' => 'いいねしていない腕時計',
        'description' => '検索で表示されない商品です',
        'price' => 3000,
        'condition' => '良好',
    ]);

    Like::create([
        'user_id' => $user->id,
        'item_id' => $matchedLikedItem->id,
    ]);

    Like::create([
        'user_id' => $user->id,
        'item_id' => $unmatchedLikedItem->id,
    ]);

    $this->actingAs($user)
        ->get(route('items.index', ['tab' => 'mylist', 'keyword' => '腕時計']))
        ->assertOk()
        ->assertSeeText('いいねした腕時計')
        ->assertDontSeeText('いいねしたバッグ')
        ->assertDontSeeText('いいねしていない腕時計');
});

test('a guest still sees no items on the mylist tab when searching', function () {
    $seller = User::factory()->create();

    Item::create([
        'user_id' => $seller->id,
        'name' => '未ログイン検索に出ない腕時計',
        'description' => '商品の説明です',
        'price' => 1000,
        'condition' => '良好',
    ]);

    $this->get(route('items.index', ['tab' => 'mylist', 'keyword' => '腕時計']))
        ->assertOk()
        ->assertSeeText('商品がありません。')
        ->assertDontSeeText('未ログイン検索に出ない腕時計');
});
