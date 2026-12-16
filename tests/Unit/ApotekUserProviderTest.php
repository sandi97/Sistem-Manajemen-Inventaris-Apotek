<?php

namespace Tests\Unit;

use App\Auth\ApotekUserProvider;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApotekUserProviderTest extends TestCase
{
    public function test_valid_legacy_hash_is_replaced_with_a_laravel_hash(): void
    {
        $password = 'LegacyPassword!23';
        $salt = 'fixed-test-salt';
        $user = new PersistablePengguna([
            'status_akun' => 'aktif',
            'salt' => $salt,
            'password_hash' => hash('sha256', $password.$salt),
        ]);
        $provider = new ApotekUserProvider(app('hash'), Pengguna::class);

        $this->assertTrue($provider->validateCredentials($user, ['password' => $password]));
        $this->assertTrue($user->wasSaved);
        $this->assertNull($user->salt);
        $this->assertTrue(Hash::check($password, $user->password_hash));
    }

    public function test_wrong_or_inactive_credentials_are_not_upgraded(): void
    {
        $password = 'LegacyPassword!23';
        $salt = 'fixed-test-salt';
        $legacyHash = hash('sha256', $password.$salt);
        $provider = new ApotekUserProvider(app('hash'), Pengguna::class);

        $wrongPasswordUser = new PersistablePengguna([
            'status_akun' => 'aktif',
            'salt' => $salt,
            'password_hash' => $legacyHash,
        ]);
        $this->assertFalse($provider->validateCredentials($wrongPasswordUser, ['password' => 'wrong']));
        $this->assertFalse($wrongPasswordUser->wasSaved);

        $inactiveUser = new PersistablePengguna([
            'status_akun' => 'nonaktif',
            'salt' => $salt,
            'password_hash' => $legacyHash,
        ]);
        $this->assertFalse($provider->validateCredentials($inactiveUser, ['password' => $password]));
        $this->assertFalse($inactiveUser->wasSaved);
    }

    public function test_existing_laravel_hash_is_verified_without_rehashing_unnecessarily(): void
    {
        $user = new PersistablePengguna([
            'status_akun' => 'aktif',
            'salt' => null,
            'password_hash' => Hash::make('LaravelPassword!23'),
        ]);
        $provider = new ApotekUserProvider(app('hash'), Pengguna::class);

        $this->assertTrue($provider->validateCredentials($user, ['password' => 'LaravelPassword!23']));
        $this->assertFalse($user->wasSaved);
        $this->assertFalse($provider->validateCredentials($user, ['password' => 'wrong']));
    }
}

class PersistablePengguna extends Pengguna
{
    public bool $wasSaved = false;

    public function save(array $options = []): bool
    {
        $this->wasSaved = true;

        return true;
    }
}
