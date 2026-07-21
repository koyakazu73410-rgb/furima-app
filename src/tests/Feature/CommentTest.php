<?php

use App\Models\Item;
use App\Models\User;
use App\Models\Comment;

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

test('a logged in user can post a comment', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(
        route('comments.store', $this->item),
        ['comment' => '購入を検討しています。'],
    );

    $response->assertRedirect(route('items.show', $this->item));

    $this->assertDatabaseHas('comments', [
        'user_id' => $user->id,
        'item_id' => $this->item->id,
        'comment' => '購入を検討しています。',
    ]);
});

test('a guest cannot post a comment and does not see the comment form', function () {
    $this->get(route('items.show', $this->item))
        ->assertOk()
        ->assertDontSee('コメントを投稿する');

    $this->post(
        route('comments.store', $this->item),
        ['comment' => '投稿できないコメント'],
    )->assertRedirect(route('login'));

    $this->assertDatabaseCount('comments', 0);
});

test('a comment is required', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('items.show', $this->item))
        ->post(route('comments.store', $this->item), ['comment' => ''])
        ->assertRedirect(route('items.show', $this->item))
        ->assertSessionHasErrors('comment');

    $this->assertDatabaseCount('comments', 0);
});

test('a comment must not exceed 255 characters', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('items.show', $this->item))
        ->post(route('comments.store', $this->item), [
            'comment' => str_repeat('あ', 256),
        ])
        ->assertRedirect(route('items.show', $this->item))
        ->assertSessionHasErrors('comment');

    $this->assertDatabaseCount('comments', 0);
});

test('a comment max length error is displayed on the item detail page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('items.show', $this->item))
        ->post(route('comments.store', $this->item), [
            'comment' => str_repeat('あ', 256),
        ])
        ->assertRedirect(route('items.show', $this->item));

    $this->actingAs($user)
        ->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSee('コメントは、255文字以下にしてください。');
});

test('comment authors profile images are displayed per comment', function () {
    $firstUser = User::factory()->create([
        'name' => '画像ありユーザー',
        'profile_image' => 'profiles/first-user.png',
    ]);
    $secondUser = User::factory()->create([
        'name' => '画像なしユーザー',
        'profile_image' => null,
    ]);

    Comment::create([
        'user_id' => $firstUser->id,
        'item_id' => $this->item->id,
        'comment' => '画像ありコメント',
    ]);
    Comment::create([
        'user_id' => $secondUser->id,
        'item_id' => $this->item->id,
        'comment' => '画像なしコメント',
    ]);

    $this->get(route('items.show', $this->item))
        ->assertOk()
        ->assertSee('画像ありユーザー')
        ->assertSee('画像なしユーザー')
        ->assertSee('storage/profiles/first-user.png')
        ->assertSee('画像ありユーザーのプロフィール画像')
        ->assertSee('画像ありコメント')
        ->assertSee('画像なしコメント');
});
