<?php

namespace App\Support;

class ContactLinks
{
    /**
     * Links that call or write to the village; an entry is left out when its value cannot be used.
     *
     * @param  array<string, mixed>  $contact
     * @return array{phone?: string, email?: string}
     */
    public static function for(array $contact): array
    {
        $phone = preg_replace('/[^0-9+]/', '', (string) ($contact['phone'] ?? ''));
        $email = (string) ($contact['email'] ?? '');

        return array_filter([
            'phone' => $phone !== '' ? 'tel:'.$phone : null,
            'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$email : null,
        ]);
    }
}
