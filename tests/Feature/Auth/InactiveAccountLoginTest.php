<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InactiveAccountLoginTest extends TestCase
{
    public function test_inactive_account_shows_message_instead_of_creating_duplicate_user(): void
    {
        $connection = DB::connection();
        $connection->beginTransaction();

        try {
            $user = User::query()->firstOrFail();
            $user->password = Hash::make('TestPassword123!');
            $user->save();
            $user->delete();

            $this->from('/login')
                ->post('/login', [
                    'email' => $user->email,
                    'password' => 'TestPassword123!',
                ])
                ->assertRedirect('/login')
                ->assertSessionHas(
                    'inactive_account',
                    'Tu cuenta está inactiva. Para solicitar su activación, comunícate con coordinación.'
                );

            $this->assertSame(
                1,
                User::withTrashed()->where('person_id', $user->person_id)->count()
            );
            $this->assertNotNull(User::withTrashed()->findOrFail($user->id)->deleted_at);
        } finally {
            $connection->rollBack();
        }
    }
}
