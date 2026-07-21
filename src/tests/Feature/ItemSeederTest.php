<?php

use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ItemSeeder;

test('category seeder creates the fourteen requirement sheet categories', function () {
    $this->seed(CategorySeeder::class);

    expect(Category::count())->toBe(14);

    foreach ([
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
    ] as $categoryName) {
        $this->assertDatabaseHas('categories', ['name' => $categoryName]);
    }
});

test('item seeder creates the ten requirement sheet items with expected image values', function () {
    User::factory()->create(['id' => 1]);

    $this->seed(CategorySeeder::class);
    $this->seed(ItemSeeder::class);

    $expectedItems = [
        ['name' => '腕時計', 'price' => 15000, 'condition' => '良好', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Armani+Mens+Clock.jpg'],
        ['name' => 'HDD', 'price' => 5000, 'condition' => '目立った傷や汚れなし', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/HDD+Hard+Disk.jpg'],
        ['name' => '玉ねぎ3束', 'price' => 300, 'condition' => 'やや傷や汚れあり', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/iLoveIMG+d.jpg'],
        ['name' => '革靴', 'price' => 4000, 'condition' => '状態が悪い', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Leather+Shoes+Product+Photo.jpg'],
        ['name' => 'ノートPC', 'price' => 45000, 'condition' => '良好', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Living+Room+Laptop.jpg'],
        ['name' => 'マイク', 'price' => 8000, 'condition' => '目立った傷や汚れなし', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Music+Mic+4632231.jpg'],
        ['name' => 'ショルダーバッグ', 'price' => 3500, 'condition' => 'やや傷や汚れあり', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Purse+fashion+pocket.jpg'],
        ['name' => 'タンブラー', 'price' => 500, 'condition' => '状態が悪い', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Tumbler+souvenir.jpg'],
        ['name' => 'コーヒーミル', 'price' => 4000, 'condition' => '良好', 'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Waitress+with+Coffee+Grinder.jpg'],
        ['name' => 'メイクセット', 'price' => 2500, 'condition' => '目立った傷や汚れなし', 'image' => 'images/items/makeup-set.jpg'],
    ];

    expect(Item::count())->toBe(10);

    foreach ($expectedItems as $expectedItem) {
        $this->assertDatabaseHas('items', $expectedItem);
    }
});

test('makeup set seeded image is displayed from public image path', function () {
    User::factory()->create(['id' => 1]);

    $this->seed(CategorySeeder::class);
    $this->seed(ItemSeeder::class);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSeeText('メイクセット')
        ->assertSee('/images/items/makeup-set.jpg')
        ->assertSee('メイクセットの商品画像')
        ->assertDontSeeText('No image');
});

test('item seeder updates existing requirement sheet items instead of duplicating them', function () {
    User::factory()->create(['id' => 1]);

    $this->seed(CategorySeeder::class);

    Item::create([
        'user_id' => 1,
        'name' => '腕時計',
        'description' => '古い説明',
        'price' => 5000,
        'condition' => '古い状態',
        'image' => null,
    ]);

    $this->seed(ItemSeeder::class);

    expect(Item::where('name', '腕時計')->count())->toBe(1);

    $this->assertDatabaseHas('items', [
        'name' => '腕時計',
        'description' => 'スタイリッシュなデザインのメンズ腕時計',
        'price' => 15000,
        'condition' => '良好',
        'image' => 'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Armani+Mens+Clock.jpg',
    ]);
});

test('item seeder syncs categories for all requirement sheet items', function () {
    User::factory()->create(['id' => 1]);

    $this->seed(CategorySeeder::class);
    $this->seed(ItemSeeder::class);
    $this->seed(ItemSeeder::class);

    $items = Item::with('categories')->get();

    expect($items)->toHaveCount(10);
    expect($items->every(fn (Item $item) => $item->categories->isNotEmpty()))->toBeTrue();

    $onions = Item::where('name', '玉ねぎ3束')->with('categories')->firstOrFail();

    expect($onions->categories->pluck('name')->all())->toBe(['キッチン']);
    expect($onions->categories)->toHaveCount(1);
});
