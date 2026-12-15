<?php

namespace App\Contracts;

interface NotificationProviderInterface
{
    /**
     * Send a notification message to a recipient.
     *
     * @param  string  $recipient  Phone number or user contact identifier
     * @param  string  $message    Message content to deliver
     * @param  array<string, mixed>  $context  Optional metadata (e.g. booking_id, event)
     * @return bool  True when delivery/simulation succeeded, false otherwise
     */
    public function send(string $recipient, string $message, array $context = []): bool;
}
