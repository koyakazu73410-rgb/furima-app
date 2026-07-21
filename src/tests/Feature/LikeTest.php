<?php

use App\Models\Item;
use App\Models\Like;
use App\Models\User;

beforeEach(function () {
    $this->seller = User::factory()->create();
    $this->item = Item::create([
        'user_id' => $this->seller->id,
        'name' => '腕時計',
        'description' => 'シンプルな腕時計です',
        'price' => 5000,
        'condition' => '良好',
    ]);
});

test('a logged in user can like an item', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('likes.store', $this->item));

    $response->assertRedirect(route('items.show', $this->item));

    $this->assertDatabaseHas('likes', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
    ]);
});

test('a logged in user can unlike an item', function () {
    $user = User::factory()->create();
    Like::create([
        'user_id' => $user->id,
        'item_id' => $this->item->id,
    ]);

    $response = $this->actingAs($user)->delete(route('likes.destroy', $this->item));

    $response->assertRedirect(route('items.show', $this->item));

    $this->assertDatabaseMissing('likes', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
    ]);
});

test('a guest cannot like an item and does not see the like button', function () {
    $this->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSeeText('いいね数：0')
        ->assertDontSee('いいね</button>', false)
        ->assertDontSee('いいね解除');

    $this->post(route('likes.store', $this->item))
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('likes', 0);
});

test('the same user cannot like the same item twice', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('likes.store', $this->item));
    $this->actingAs($user)->post(route('likes.store', $this->item));

    $this->assertDatabaseCount('likes', 1);
    $this->assertDatabaseHas('likes', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
    ]);
});

test('an item detail page displays like count and the correct like button', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSeeText('いいね数：0')
        ->assertSee('いいね</button>', false)
        ->assertDontSee('いいね解除');

    Like::create([
        'user_id' => $user->id,
        'item_id' => $this->item->id,
    ]);

    $this->actingAs($user)
        ->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSeeText('いいね数：1')
        ->assertSee('いいね解除')
        ->assertDontSee('いいね</button>', false);
});
