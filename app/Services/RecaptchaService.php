<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaService
{
    public function verify(?string $response, ?string $remoteIp = null): bool
    {
        $secret = config('services.recaptcha.secret_key');

        if (! is_string($secret) || $secret === '') {
            return false;
        }

        if ($response === null || $response === '') {
            return false;
        }

        $verify = $this->tlsVerifyPath();

        $result = Http::asForm()
            ->timeout(10)
            ->withOptions(['verify' => $verify])
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $response,
                'remoteip' => $remoteIp,
            ]);

        if (! $result->successful()) {
            return false;
        }

        return $result->json('success') === true;
    }

    /**
     * Resolve Guzzle `verify` option: path to CA bundle, true, or false.
     */
    private function tlsVerifyPath(): bool|string
    {
        $configured = config('services.recaptcha.ca_bundle');

        if ($configured === 'false' || $configured === false || $configured === '0') {
            return false;
        }

        if (is_string($configured) && $configured !== '' && is_file($configured)) {
            return $configured;
        }

        $bundled = storage_path('certs/cacert.pem');

        if (is_file($bundled)) {
            return $bundled;
        }

        return true;
    }
}
