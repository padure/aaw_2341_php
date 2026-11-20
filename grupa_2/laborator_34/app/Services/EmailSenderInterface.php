<?php

namespace App\Services;

interface EmailSenderInterface
{
    public function send(
        string $recipient,
        string $subject,
        string $htmlBody,
        string $plainTextBody,
        string $attachmentName,
        string $attachmentContents
    ): void;
}
