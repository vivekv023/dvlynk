<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use PragmaRX\Google2FALaravel\Google2FA;

class TwoFactorAuthService
{
    protected ?string $apiKey;
    protected string $provider;

    public function __construct()
    {
        $this->apiKey = config('services.2fa.api_key');
        $this->provider = config('services.2fa.provider', 'totp');
    }

    public function generateSecret(User $user): array
    {
        $secret = $this->generateSecretKey();
        
        $user->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_enabled' => false,
        ]);

        $qrCodeUrl = $this->generateQrCodeUrl(
            $user->email,
            $secret,
            config('app.name')
        );

        return [
            'success' => true,
            'secret' => $secret,
            'qr_code_url' => $qrCodeUrl,
            'message' => '2FA secret generated. Scan the QR code with your authenticator app.',
        ];
    }

    protected function generateSecretKey(): string
    {
        return substr(str_replace(['+', '=', '/'], '', base64_encode(random_bytes(32))), 0, 32);
    }

    protected function generateQrCodeUrl(string $email, string $secret, string $appName): string
    {
        $otpAuthUrl = "otpauth://totp/{$appName}:" . urlencode($email) . "?secret={$secret}&issuer=" . urlencode($appName);
        
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($otpAuthUrl);
    }

    public function enableTwoFactor(User $user, string $code): array
    {
        if (!$user->two_factor_secret) {
            return [
                'success' => false,
                'message' => 'No 2FA secret found. Please generate one first.',
            ];
        }

        $secret = decrypt($user->two_factor_secret);
        
        if (!$this->verifyCode($secret, $code)) {
            return [
                'success' => false,
                'message' => 'Invalid verification code. Please try again.',
            ];
        }

        $recoveryCodes = $this->generateRecoveryCodes();
        
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_verified_at' => now(),
        ]);

        return [
            'success' => true,
            'recovery_codes' => $recoveryCodes,
            'message' => 'Two-factor authentication enabled successfully. Save your recovery codes in a safe place.',
        ];
    }

    protected function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    public function verifyCode(string $secret, string $code): bool
    {
        $code = preg_replace('/[^0-9]/', '', $code);
        
        if (strlen($code) !== 6) {
            return false;
        }

        $secret = str_replace(' ', '', $secret);
        
        $time = floor(time() / 30);
        
        for ($offset = -1; $offset <= 1; $offset++) {
            $t = $time + $offset;
            $expectedCode = $this->getOtp($secret, $t);
            
            if (hash_equals($expectedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    protected function getOtp(string $secret, int $time): string
    {
        $secretKey = $this->base32Decode($secret);
        
        $timeHex = str_pad(dechex($time), 16, '0', STR_PAD_LEFT);
        $timeBinary = hex2bin($timeHex);
        
        $hash = hash_hmac('sha1', $timeBinary, $secretKey, true);
        
        $offset = ord(substr($hash, -1)) & 0x0F;
        
        $binary = substr($hash, $offset, 4);
        $unpacked = unpack('N', $binary);
        $number = $unpacked[1] & 0x7FFFFFFF;
        
        return str_pad($number % 1000000, 6, '0', STR_PAD_LEFT);
    }

    protected function base32Decode(string $base32): string
    {
        $base32 = strtoupper($base32);
        $base32Chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        
        $bits = '';
        for ($i = 0; $i < strlen($base32); $i++) {
            $val = strpos($base32Chars, $base32[$i]);
            if ($val === false) {
                continue;
            }
            $bits .= str_pad(decbin($val), 5, '0', STR_PAD_LEFT);
        }
        
        $bytes = str_split($bits, 8);
        $result = '';
        foreach ($bytes as $byte) {
            if (strlen($byte) === 8) {
                $result .= chr(bindec($byte));
            }
        }
        
        return $result;
    }

    public function disableTwoFactor(User $user, string $password): array
    {
        if (!password_verify($password, $user->password)) {
            return [
                'success' => false,
                'message' => 'Invalid password.',
            ];
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_recovery_codes' => null,
            'two_factor_verified_at' => null,
        ]);

        return [
            'success' => true,
            'message' => 'Two-factor authentication disabled.',
        ];
    }

    public function verifyWithRecoveryCode(User $user, string $code): array
    {
        if (!$user->two_factor_enabled || !$user->two_factor_recovery_codes) {
            return [
                'success' => false,
                'message' => '2FA is not enabled for this user.',
            ];
        }

        $codes = json_decode(decrypt($user->two_factor_recovery_codes), true);
        
        $code = strtoupper($code);
        
        $key = array_search($code, $codes);
        
        if ($key !== false) {
            unset($codes[$key]);
            $codes = array_values($codes);
            
            $user->update([
                'two_factor_recovery_codes' => encrypt(json_encode($codes)),
            ]);

            return [
                'success' => true,
                'message' => 'Verification successful.',
                'remaining_codes' => count($codes),
            ];
        }

        return [
            'success' => false,
            'message' => 'Invalid recovery code.',
        ];
    }

    public function sendVerificationCode(User $user): array
    {
        if (empty($user->phone)) {
            return [
                'success' => false,
                'message' => 'No phone number on file.',
            ];
        }

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        Cache::put('2fa_sms_' . $user->id, $code, now()->addMinutes(5));
        
        if ($this->provider === 'sms' && !empty($this->apiKey)) {
            $this->sendSms($user->phone, "Your Digital VCard verification code is: {$code}");
        }

        return [
            'success' => true,
            'message' => 'Verification code sent to your phone.',
        ];
    }

    public function verifySmsCode(User $user, string $code): bool
    {
        $cachedCode = Cache::get('2fa_sms_' . $user->id);
        
        if ($cachedCode && hash_equals($cachedCode, $code)) {
            Cache::forget('2fa_sms_' . $user->id);
            return true;
        }
        
        return false;
    }

    protected function sendSms(string $to, string $message): void
    {
        Log::info("SMS 2FA: {$message} to {$to}");
    }

    public function getTwoFactorStatus(User $user): array
    {
        return [
            'enabled' => $user->two_factor_enabled ?? false,
            'verified_at' => $user->two_factor_verified_at?->toIso8601String(),
            'methods' => [
                'totp' => [
                    'enabled' => !empty($user->two_factor_secret),
                    'name' => 'Authenticator App',
                ],
                'sms' => [
                    'enabled' => !empty($user->phone),
                    'name' => 'SMS Code',
                ],
            ],
        ];
    }

    public function regenerateRecoveryCodes(User $user): array
    {
        if (!$user->two_factor_enabled) {
            return [
                'success' => false,
                'message' => '2FA is not enabled.',
            ];
        }

        $recoveryCodes = $this->generateRecoveryCodes();
        
        $user->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        return [
            'success' => true,
            'recovery_codes' => $recoveryCodes,
            'message' => 'Recovery codes regenerated. Old codes are now invalid.',
        ];
    }
}
