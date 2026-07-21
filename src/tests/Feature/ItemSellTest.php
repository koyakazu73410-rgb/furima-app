<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('a guest cannot view or submit the sell page', function () {
    $this->get(route('items.create'))
        ->assertRedirect(route('login'));

    $this->post(route('items.store'), [])
        ->assertRedirect(route('login'));
});

test('a logged in user can view the sell page', function () {
    $user = User::factory()->create();
    Category::create(['name' => 'ファッション']);
    Category::create(['name' => '家電']);

    $this->actingAs($user)
        ->get(route('items.create'))
        ->assertOk()
        ->assertSeeText([
            '商品出品',
            '商品画像',
            '商品の詳細',
            'カテゴリ',
            'ファッション',
            '家電',
            '商品状態',
            '商品名と説明',
            '商品名',
            'ブランド名',
            '商品説明',
            '販売価格',
        ])
        ->assertSee('method="POST"', false)
        ->assertSee('action="' . route('items.store') . '"', false)
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="_token"', false)
        ->assertSee('name="image"', false)
        ->assertSee('accept=".jpeg,.png,image/jpeg,image/png"', false)
        ->assertSee('name="categories[]"', false)
        ->assertSee('name="condition"', false)
        ->assertSee('name="name"', false)
        ->assertSee('name="brand_name"', false)
        ->assertSee('name="description"', false)
        ->assertSee('name="price"', false)
        ->assertDontSee('required', false)
        ->assertDontSee('maxlength="255"', false)
        ->assertDontSee('min="0"', false)
        ->assertDontSee('type="number"', false);
});

test('a logged in user can sell an item with categories', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);
    $anotherCategory = Category::create(['name' => 'メンズ']);

    $response = $this->actingAs($user)->post(route('items.store'), [
        'image' => UploadedFile::fake()->image('item.png'),
        'name' => '出品する腕時計',
        'brand_name' => 'テストブランド',
        'description' => 'きれいな腕時計です',
        'categories' => [$category->id, $anotherCategory->id],
        'condition' => '良好',
        'price' => 5000,
    ]);

    $response->assertRedirect(route('mypage.index', ['page' => 'sell']));

    $this->assertDatabaseHas('items', [
        'user_id' => $user->id,
        'name' => '出品する腕時計',
        'description' => 'きれいな腕時計です',
        'condition' => '良好',
        'price' => 5000,
    ]);

    $item = $user->items()->where('name', '出品する腕時計')->first();

    expect($item)->not->toBeNull()
        ->and($item->image)->not->toBeNull();

    Storage::disk('public')->assertExists(str_replace('storage/', '', $item->image));

    $this->assertDatabaseHas('category_item', [
        'item_id' => $item->id,
        'category_id' => $category->id,
    ]);

    $this->assertDatabaseHas('category_item', [
        'item_id' => $item->id,
        'category_id' => $anotherCategory->id,
    ]);

    $this->actingAs($user)
        ->get(route('mypage.index', ['page' => 'sell']))
        ->assertOk()
        ->assertSeeText('出品する腕時計');
});

test('brand name is optional when selling an item', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);

    $this->actingAs($user)->post(route('items.store'), [
        'image' => UploadedFile::fake()->image('item.png'),
        'name' => 'ブランドなし商品',
        'brand_name' => '',
        'description' => 'ブランド名がない商品です',
        'categories' => [$category->id],
        'condition' => '良好',
        'price' => 3000,
    ])->assertRedirect(route('mypage.index', ['page' => 'sell']));

    $this->assertDatabaseHas('items', [
        'user_id' => $user->id,
        'name' => 'ブランドなし商品',
        'description' => 'ブランド名がない商品です',
        'condition' => '良好',
        'price' => 3000,
    ]);
});

test('sell item accepts formatted price input', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);

    $this->actingAs($user)->post(route('items.store'), [
        'image' => UploadedFile::fake()->image('item.png'),
        'name' => '価格表記つき商品',
        'description' => 'カンマや全角を含む価格の商品です',
        'categories' => [$category->id],
        'condition' => '良好',
        'price' => '￥１,０００',
    ])->assertRedirect(route('mypage.index', ['page' => 'sell']));

    $this->assertDatabaseHas('items', [
        'user_id' => $user->id,
        'name' => '価格表記つき商品',
        'price' => 1000,
    ]);
});

test('sell item validation requires valid input', function (array $payload, string $errorKey) {
    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);

    $defaultPayload = [
        'image' => UploadedFile::fake()->image('item.png'),
        'name' => '出品商品',
        'description' => '商品の説明です',
        'categories' => [$category->id],
        'condition' => '良好',
        'price' => 1000,
    ];

    $this->actingAs($user)
        ->from(route('items.create'))
        ->post(route('items.store'), array_merge($defaultPayload, $payload))
        ->assertRedirect(route('items.create'))
        ->assertSessionHasErrors($errorKey);

    $this->assertDatabaseMissing('items', [
        'name' => $payload['name'] ?? '出品商品',
    ]);
})->with([
    'image is required' => [['image' => null], 'image'],
    'name is required' => [['name' => ''], 'name'],
    'description is required' => [['description' => ''], 'description'],
    'description must not exceed 255 characters' => [['description' => str_repeat('あ', 256)], 'description'],
    'categories are required' => [['categories' => []], 'categories'],
    'condition is required' => [['condition' => ''], 'condition'],
    'price is required' => [['price' => ''], 'price'],
    'price must be integer' => [['price' => 'abc'], 'price'],
    'price must be zero or greater' => [['price' => -1], 'price'],
]);

test('sell item accepts zero yen price', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);

    $this->actingAs($user)->post(route('items.store'), [
        'image' => UploadedFile::fake()->image('item.png'),
        'name' => '0円の商品',
        'description' => '0円で出品する商品です',
        'categories' => [$category->id],
        'condition' => '良好',
        'price' => 0,
    ])->assertRedirect(route('mypage.index', ['page' => 'sell']));

    $this->assertDatabaseHas('items', [
        'user_id' => $user->id,
        'name' => '0円の商品',
        'price' => 0,
    ]);
});

test('sell item category must exist', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('items.create'))
        ->post(route('items.store'), [
            'image' => UploadedFile::fake()->image('item.png'),
            'name' => '出品商品',
            'description' => '商品の説明です',
            'categories' => [999999],
            'condition' => '良好',
            'price' => 1000,
        ])
        ->assertRedirect(route('items.create'))
        ->assertSessionHasErrors('categories.0');

    $this->assertDatabaseMissing('items', [
        'name' => '出品商品',
    ]);
});

test('sell item image must be jpeg or png image', function () {
    $user = User::factory()->create();
    $category = Category::create(['name' => 'ファッション']);

    $this->actingAs($user)
        ->from(route('items.create'))
        ->post(route('items.store'), [
            'image' => UploadedFile::fake()->create('item.gif', 10, 'image/gif'),
            'name' => '出品商品',
            'description' => '商品の説明です',
            'categories' => [$category->id],
            'condition' => '良好',
            'price' => 1000,
        ])
        ->assertRedirect(route('items.create'))
        ->assertSessionHasErrors('image');

    $this->assertDatabaseMissing('items', [
        'name' => '出品商品',
    ]);
});
