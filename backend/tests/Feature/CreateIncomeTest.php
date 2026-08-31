<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateIncomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_record_an_income(): void
    {
        $user = $this->createUser();
        $account = Account::create(['name' => 'Cuenta principal']);
        $user->accounts()->attach($account, ['role' => 'owner']);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/transactions', [
            'account_id' => $account->id,
            'amount' => '150000.00',
            'description' => 'Pago de nómina',
            'occurred_on' => '2026-08-18',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.type', 'income')
            ->assertJsonPath('data.entries.0.direction', 'inflow');

        $this->assertDatabaseHas('transactions', [
            'type' => 'income',
            'created_by_user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('transaction_entries', [
            'transaction_id' => Transaction::firstOrFail()->id,
            'account_id' => $account->id,
            'direction' => 'inflow',
            'amount' => 150000,
        ]);
    }

    public function test_viewer_cannot_record_an_income(): void
    {
        $user = $this->createUser();
        $account = Account::create(['name' => 'Cuenta compartida']);
        $user->accounts()->attach($account, ['role' => 'viewer']);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/transactions', [
            'account_id' => $account->id,
            'amount' => '150000.00',
            'occurred_on' => '2026-08-18',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('transactions', 0);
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
