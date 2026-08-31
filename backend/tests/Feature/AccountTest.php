<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_an_account_and_becomes_its_owner(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/accounts', [
            'name' => 'Bancolombia',
            'currency' => 'cop',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Bancolombia')
            ->assertJsonPath('data.currency', 'COP')
            ->assertJsonPath('data.balance', '0.00');

        $account = Account::firstOrFail();

        $this->assertDatabaseHas('users_accounts', [
            'user_id' => $user->id,
            'account_id' => $account->id,
            'role' => 'owner',
        ]);
    }

    public function test_user_only_sees_its_own_active_accounts_with_calculated_balance(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $mainAccount = Account::create(['name' => 'Principal']);
        $sharedAccount = Account::create(['name' => 'Ahorros']);
        $otherAccount = Account::create(['name' => 'Privada']);

        $user->accounts()->attach($mainAccount, ['role' => 'owner']);
        $user->accounts()->attach($sharedAccount, ['role' => 'viewer']);
        $otherUser->accounts()->attach($otherAccount, ['role' => 'owner']);

        $transaction = Transaction::create([
            'type' => 'income',
            'occurred_on' => '2026-08-18',
            'created_by_user_id' => $user->id,
        ]);
        $transaction->entries()->create([
            'account_id' => $mainAccount->id,
            'direction' => 'inflow',
            'amount' => '200000.00',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/accounts');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Ahorros')
            ->assertJsonPath('data.1.name', 'Principal')
            ->assertJsonPath('data.1.balance', '200000.00')
            ->assertJsonMissing(['name' => 'Privada']);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Ana',
            'lastname' => 'Gómez',
            'username' => fake()->unique()->userName(),
            'password' => Hash::make('password'),
            'birthdate' => '1995-01-01',
            'document' => fake()->unique()->numerify('##########'),
            'status' => 1,
        ]);
    }
}
