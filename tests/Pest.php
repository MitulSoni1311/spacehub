<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function (): void {
        $this->seed(PermissionSeeder::class);
    })
    ->in('Feature');

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

function signInAsStaff(): User
{
    $user = User::factory()->staff()->create();

    test()->actingAs($user);
    test()->withoutMiddleware(ValidateCsrfToken::class);

    return $user;
}

function signInAsAdmin(): User
{
    $user = User::factory()->admin()->create();

    test()->actingAs($user);
    test()->withoutMiddleware(ValidateCsrfToken::class);

    return $user;
}
