<?php

namespace App\Auth;

use App\Models\Pengguna;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use RuntimeException;

class ApotekUserProvider extends EloquentUserProvider
{
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        if (! $user instanceof Pengguna || $user->status_akun !== 'aktif') {
            return false;
        }

        $password = $credentials['password'] ?? null;

        if (! is_string($password) || $password === '') {
            return false;
        }

        $storedHash = $user->getAuthPassword();

        if ($this->isLaravelHash($storedHash)) {
            if (! password_verify($password, $storedHash)) {
                return false;
            }

            if ($this->needsLaravelRehash($storedHash) || $user->salt !== null) {
                $this->replaceCredentialsWithLaravelHash($user, $password);
            }

            return true;
        }

        $legacyHash = hash('sha256', $password.($user->salt ?? ''));

        if (! hash_equals($storedHash, $legacyHash)) {
            return false;
        }

        $this->replaceCredentialsWithLaravelHash($user, $password);

        return true;
    }

    private function isLaravelHash(string $hash): bool
    {
        $algorithm = password_get_info($hash)['algoName'] ?? 'unknown';

        return in_array($algorithm, ['bcrypt', 'argon2i', 'argon2id'], true);
    }

    private function needsLaravelRehash(string $hash): bool
    {
        $algorithm = password_get_info($hash)['algoName'] ?? 'unknown';
        $driver = config('hashing.driver');
        $usesConfiguredDriver = match ($driver) {
            'bcrypt' => $algorithm === 'bcrypt',
            'argon' => in_array($algorithm, ['argon2i', 'argon2id'], true),
            'argon2id' => $algorithm === 'argon2id',
            default => false,
        };

        return ! $usesConfiguredDriver || $this->hasher->needsRehash($hash);
    }

    private function replaceCredentialsWithLaravelHash(Pengguna $user, string $password): void
    {
        $saved = $user->forceFill([
            'password_hash' => $this->hasher->make($password),
            'salt' => null,
        ])->save();

        if (! $saved) {
            throw new RuntimeException('Unable to upgrade the pengguna password hash.');
        }
    }
}
