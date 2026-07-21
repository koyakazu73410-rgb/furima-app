<?php

use App\Models\Item;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seller = User::factory()->create();
    $this->item = Item::create([
        'user_id' => $this->seller->id,
        'name' => '腕時計',
        'description' => 'シンプルな腕時計です',
        'price' => 5000,
        'condition' => '良好',
        'image' => 'storage/items/watch.png',
    ]);
});

test('a logged in user can view the purchase page with their shipping address', function () {
    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->get(route('purchases.create', $this->item))
        ->assertOk()
        ->assertSeeText([
            '商品購入',
            '腕時計',
            '5,000',
            '配送先を変更する',
            '支払い方法',
            '郵便番号',
            '住所',
            '建物名',
        ])
        ->assertSeeText('No image')
        ->assertDontSee('/storage/items/watch.png')
        ->assertDontSee('腕時計の商品画像')
        ->assertSee('value="123-4567"', false)
        ->assertSee('value="東京都渋谷区"', false)
        ->assertSee('value="テストビル101"', false);
});

test('a guest cannot access the purchase page or purchase an item', function () {
    $this->get(route('purchases.create', $this->item))
        ->assertRedirect(route('login'));

    $this->post(route('purchases.store', $this->item), [
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ])->assertRedirect(route('login'));

    $this->get(route('purchases.address.edit', $this->item))
        ->assertRedirect(route('login'));

    $this->patch(route('purchases.address.update', $this->item), [
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ])->assertRedirect(route('login'));

    $this->assertDatabaseCount('purchases', 0);
});

test('a logged in user can view the shipping address edit page', function () {
    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->get(route('purchases.address.edit', $this->item))
        ->assertOk()
        ->assertSeeText([
            '配送先変更',
            '郵便番号',
            '住所',
            '建物名',
            '更新する',
        ])
        ->assertSee('value="123-4567"', false)
        ->assertSee('value="東京都渋谷区"', false)
        ->assertSee('value="テストビル101"', false);
});

test('a logged in user can update the shipping address and see it on the purchase page', function () {
    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->patch(route('purchases.address.update', $this->item), [
            'postal_code' => '987-6543',
            'address' => '大阪府大阪市',
            'building' => 'サンプルマンション202',
        ])
        ->assertRedirect(route('purchases.create', $this->item));

    $user->refresh();

    expect($user->postal_code)->toBe('987-6543')
        ->and($user->address)->toBe('大阪府大阪市')
        ->and($user->building)->toBe('サンプルマンション202');

    $this->actingAs($user)
        ->get(route('purchases.create', $this->item))
        ->assertOk()
        ->assertSee('value="987-6543"', false)
        ->assertSee('value="大阪府大阪市"', false)
        ->assertSee('value="サンプルマンション202"', false);
});

test('postal code and address are required when updating the shipping address', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('purchases.address.edit', $this->item))
        ->patch(route('purchases.address.update', $this->item), [
            'postal_code' => '',
            'address' => '',
            'building' => '',
        ])
        ->assertRedirect(route('purchases.address.edit', $this->item))
        ->assertSessionHasErrors(['postal_code', 'address']);
});

test('shipping address postal code must use valid format', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('purchases.address.edit', $this->item))
        ->patch(route('purchases.address.update', $this->item), [
            'postal_code' => '1234567',
            'address' => '東京都渋谷区',
            'building' => '',
        ])
        ->assertRedirect(route('purchases.address.edit', $this->item))
        ->assertSessionHasErrors('postal_code');
});

test('a logged in user can purchase an item', function () {
    config(['services.stripe.secret' => 'sk_test_dummy']);
    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_card',
            'url' => 'https://checkout.stripe.test/session/card',
        ]),
    ]);

    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $response = $this->actingAs($user)->post(route('purchases.store', $this->item), [
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $response->assertRedirect('https://checkout.stripe.test/session/card');
    $this->assertDatabaseCount('purchases', 0);

    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions/cs_test_card' => Http::response([
            'payment_status' => 'paid',
        ]),
    ]);

    $this->actingAs($user)
        ->get(route('purchases.success', ['item' => $this->item, 'session_id' => 'cs_test_card']))
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseHas('purchases', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);
});

test('a purchase stores the changed shipping address', function () {
    config(['services.stripe.secret' => 'sk_test_dummy']);
    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_konbini',
            'url' => 'https://checkout.stripe.test/session/konbini',
        ]),
    ]);

    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->patch(route('purchases.address.update', $this->item), [
            'postal_code' => '987-6543',
            'address' => '大阪府大阪市',
            'building' => 'サンプルマンション202',
        ]);

    $this->actingAs($user)->post(route('purchases.store', $this->item), [
        'payment_method' => 'コンビニ支払い',
        'postal_code' => '987-6543',
        'address' => '大阪府大阪市',
        'building' => 'サンプルマンション202',
    ])->assertRedirect('https://checkout.stripe.test/session/konbini');

    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions/cs_test_konbini' => Http::response([
            'payment_status' => 'paid',
        ]),
    ]);

    $this->actingAs($user)
        ->get(route('purchases.success', ['item' => $this->item, 'session_id' => 'cs_test_konbini']))
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseHas('purchases', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
        'payment_method' => 'コンビニ支払い',
        'postal_code' => '987-6543',
        'address' => '大阪府大阪市',
        'building' => 'サンプルマンション202',
    ]);
});

test('payment method is required', function () {
    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->from(route('purchases.create', $this->item))
        ->post(route('purchases.store', $this->item), [
            'payment_method' => '',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区',
            'building' => 'テストビル101',
        ])
        ->assertRedirect(route('purchases.create', $this->item))
        ->assertSessionHasErrors('payment_method');

    $this->assertDatabaseCount('purchases', 0);
});

test('the same item cannot be purchased twice', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    Purchase::create([
        'user_id' => $firstUser->id,
        'item_id' => $this->item->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($secondUser)
        ->post(route('purchases.store', $this->item), [
            'payment_method' => 'コンビニ支払い',
            'postal_code' => '987-6543',
            'address' => '大阪府大阪市',
            'building' => 'サンプルマンション202',
        ])
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseCount('purchases', 1);
});

test('a purchased item is displayed as sold on item pages', function () {
    $buyer = User::factory()->create();

    Purchase::create([
        'user_id' => $buyer->id,
        'item_id' => $this->item->id,
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertSeeText('Sold');

    $this->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSeeText('Sold')
        ->assertDontSee('購入する');
});

test('a canceled checkout does not create a purchase', function () {
    config(['services.stripe.secret' => 'sk_test_dummy']);
    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_cancel',
            'url' => 'https://checkout.stripe.test/session/cancel',
        ]),
    ]);

    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)->post(route('purchases.store', $this->item), [
        'payment_method' => 'カード支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ])->assertRedirect('https://checkout.stripe.test/session/cancel');

    $this->actingAs($user)
        ->get(route('purchases.cancel', $this->item))
        ->assertRedirect(route('purchases.create', $this->item));

    $this->assertDatabaseCount('purchases', 0);
});

test('a checkout success without paid payment status does not create a purchase', function () {
    config(['services.stripe.secret' => 'sk_test_dummy']);
    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_unpaid',
            'url' => 'https://checkout.stripe.test/session/unpaid',
        ]),
    ]);

    $user = User::factory()->create([
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)->post(route('purchases.store', $this->item), [
        'payment_method' => 'コンビニ支払い',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    Http::fake([
        'https://api.stripe.com/v1/checkout/sessions/cs_test_unpaid' => Http::response([
            'payment_status' => 'unpaid',
        ]),
    ]);

    $this->actingAs($user)
        ->get(route('purchases.success', ['item' => $this->item, 'session_id' => 'cs_test_unpaid']))
        ->assertRedirect(route('purchases.create', $this->item));

    $this->assertDatabaseCount('purchases', 0);
});

test('a user cannot purchase their own item', function () {
    $this->actingAs($this->seller)
        ->get(route('purchases.create', $this->item))
        ->assertRedirect(route('items.show', $this->item));

    $this->actingAs($this->seller)
        ->post(route('purchases.store', $this->item), [
            'payment_method' => 'カード支払い',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区',
            'building' => 'テストビル101',
        ])
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseCount('purchases', 0);
});
