<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidRealEmail implements ValidationRule
{
    private const BLOCKED_DOMAINS = [
        'mailinator.com',
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        'guerrillamail.com',
        'yopmail.com',
        'throwawaymail.com',
        'fakeinbox.com',
        'trashmail.com',
        'sharklasers.com',
        'getnada.com',
        'dispostable.com',
        'maildrop.cc',
        'example.com',
        'example.org',
        'example.net',
        'test.com',
        'invalid.com',
        'fake.com',
        'nomail.com',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $email = strtolower(trim((string) $value));
        if (! str_contains($email, '@')) {
            $fail('Please enter a valid email address.');

            return;
        }

        [, $domain] = explode('@', $email, 2);

        if (
            $domain === ''
            || in_array($domain, self::BLOCKED_DOMAINS, true)
            || str_ends_with($domain, '.invalid')
            || str_ends_with($domain, '.local')
            || str_ends_with($domain, '.localhost')
        ) {
            $fail('Please use a valid, non-disposable email address.');

            return;
        }

        if (! app()->environment('testing')) {
            $hasMx = function_exists('checkdnsrr') && (checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A'));
            if (! $hasMx) {
                $fail('Email domain does not appear to accept emails. Please use a real email address.');
            }
        }
    }
}
