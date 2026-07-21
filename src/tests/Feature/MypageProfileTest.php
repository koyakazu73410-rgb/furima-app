<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('a guest cannot view or update mypage profile', function () {
    $this->get(route('mypage.profile.edit'))
        ->assertRedirect(route('login'));

    $this->patch(route('mypage.profile.update'), [
        'name' => 'ゲスト',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ])->assertRedirect(route('login'));
});

test('a logged in user can view the mypage profile edit page', function () {
    $user = User::factory()->create([
        'name' => 'テストユーザー',
        'profile_image' => null,
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $this->actingAs($user)
        ->get(route('mypage.profile.edit'))
        ->assertOk()
        ->assertSeeText([
            'プロフィール編集',
            'ユーザー名',
            '画像なし',
            'プロフィール画像',
            '郵便番号',
            '住所',
            '建物名',
        ])
        ->assertSee('value="テストユーザー"', false)
        ->assertSee('value="123-4567"', false)
        ->assertSee('value="東京都渋谷区"', false)
        ->assertSee('value="テストビル101"', false);
});

test('a logged in user can update their mypage profile with an uploaded image', function () {
    Storage::fake('public');

    $user = User::factory()->create([
        'name' => '変更前',
        'profile_image' => null,
        'postal_code' => '111-1111',
        'address' => '変更前住所',
        'building' => null,
    ]);

    $response = $this->actingAs($user)->patch(route('mypage.profile.update'), [
        'name' => '変更後',
        'profile_image' => UploadedFile::fake()->image('profile.png'),
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => 'テストビル101',
    ]);

    $response->assertRedirect(route('items.index'));

    $user->refresh();

    expect($user->name)->toBe('変更後')
        ->and($user->postal_code)->toBe('123-4567')
        ->and($user->address)->toBe('東京都渋谷区')
        ->and($user->building)->toBe('テストビル101')
        ->and($user->profile_image)->not->toBeNull();

    Storage::disk('public')->assertExists($user->profile_image);
});

test('profile image can be omitted when updating mypage profile', function () {
    $user = User::factory()->create([
        'profile_image' => 'profiles/current.png',
    ]);

    $this->actingAs($user)
        ->patch(route('mypage.profile.update'), [
            'name' => '画像なし更新',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区',
            'building' => '',
        ])
        ->assertRedirect(route('items.index'));

    $user->refresh();

    expect($user->name)->toBe('画像なし更新')
        ->and($user->profile_image)->toBe('profiles/current.png')
        ->and($user->building)->toBeNull();
});

test('mypage profile update requires valid input', function (array $payload, string $errorKey) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('mypage.profile.edit'))
        ->patch(route('mypage.profile.update'), $payload)
        ->assertRedirect(route('mypage.profile.edit'))
        ->assertSessionHasErrors($errorKey);
})->with([
    'name is required' => [[
        'name' => '',
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => '',
    ], 'name'],
    'name must not exceed 20 characters' => [[
        'name' => str_repeat('あ', 21),
        'postal_code' => '123-4567',
        'address' => '東京都渋谷区',
        'building' => '',
    ], 'name'],
    'postal code is required' => [[
        'name' => 'テストユーザー',
        'postal_code' => '',
        'address' => '東京都渋谷区',
        'building' => '',
    ], 'postal_code'],
    'postal code format is invalid' => [[
        'name' => 'テストユーザー',
        'postal_code' => '1234567',
        'address' => '東京都渋谷区',
        'building' => '',
    ], 'postal_code'],
    'address is required' => [[
        'name' => 'テストユーザー',
        'postal_code' => '123-4567',
        'address' => '',
        'building' => '',
    ], 'address'],
]);

test('mypage profile image must be jpeg or png image', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('mypage.profile.edit'))
        ->patch(route('mypage.profile.update'), [
            'name' => 'テストユーザー',
            'profile_image' => UploadedFile::fake()->create('profile.gif', 10, 'image/gif'),
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区',
            'building' => '',
        ])
        ->assertRedirect(route('mypage.profile.edit'))
        ->assertSessionHasErrors('profile_image');
});
