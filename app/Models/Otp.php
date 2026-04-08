<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Otp extends Model
{
    public const PURPOSE_SIGNUP = 'signup';

    public const PURPOSE_LOGIN = 'login';

    protected $fillable = [
        'email',
        'otp',
        'purpose',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Create a new 6-digit OTP for the email and purpose; returns the plain code for emailing.
     */
    public static function issue(string $email, string $purpose): string
    {
        self::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->delete();

        $plain = str_pad((string) random_int(0, 999_999), 6, '0', STR_PAD_LEFT);

        self::query()->create([
            'email' => $email,
            'otp' => Hash::make($plain),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(5),
        ]);

        return $plain;
    }

    public static function verify(string $email, string $plain, string $purpose): bool
    {
        $record = self::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if ($record === null || ! Hash::check($plain, $record->otp)) {
            return false;
        }

        $record->delete();

        return true;
    }
}
