<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Item;
use App\Models\User;

test('an item detail page displays its information and comments', function () {
    $seller = User::factory()->create(['name' => '出品者']);
    $commenter = User::factory()->create(['name' => 'コメントユーザー']);
    $category = Category::create(['name' => '家電']);

    $item = Item::create([
        'user_id' => $seller->id,
        'name' => 'ノートパソコン',
        'description' => '中古のノートPCです',
        'price' => 50000,
        'condition' => '良好',
        'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/images/laptop.jpg',
    ]);

    $item->categories()->attach($category->id);

    Comment::create([
        'user_id' => $commenter->id,
        'item_id' => $item->id,
        'comment' => '購入を検討しています。',
    ]);

    expect(route('items.show', $item, false))->toBe("/item/{$item->id}");

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSee(route('items.show', $item));

    $this->get(route('items.show', $item))
        ->assertOk()
        ->assertSeeText([
            'ノートパソコン',
            '中古のノートPCです',
            'ブランド名',
            '50,000',
            '家電',
            '商品の状態',
            '良好',
            '出品者',
            'いいね数',
            'コメント数',
            'コメントユーザー',
            '購入を検討しています。',
        ])
        ->assertSee('<img src="https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/images/laptop.jpg"', false)
        ->assertSee('ノートパソコンの商品画像');
});

test('an item detail page displays no image text when local image path does not exist', function () {
    $seller = User::factory()->create();

    $item = Item::create([
        'user_id' => $seller->id,
        'name' => 'storage画像詳細商品',
        'description' => 'storage画像の商品です',
        'price' => 3000,
        'condition' => '良好',
        'image' => 'storage/items/detail-uploaded-image.png',
    ]);

    $this->get(route('items.show', $item))
        ->assertOk()
        ->assertSeeText('No image')
        ->assertDontSee('/storage/items/detail-uploaded-image.png')
        ->assertDontSee('storage画像詳細商品の商品画像');
});

test('an item detail page displays no image text when item image is not set', function () {
    $seller = User::factory()->create();

    $item = Item::create([
        'user_id' => $seller->id,
        'name' => '画像なし詳細商品',
        'description' => '画像がない商品です',
        'price' => 3000,
        'condition' => '良好',
        'image' => null,
    ]);

    $this->get(route('items.show', $item))
        ->assertOk()
        ->assertSeeText('No image')
        ->assertDontSee('画像なし詳細商品の商品画像');
});
