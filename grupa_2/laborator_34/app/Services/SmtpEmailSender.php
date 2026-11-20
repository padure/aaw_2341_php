<?php

namespace App\Services;

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

class SmtpEmailSender implements EmailSenderInterface
{
    public function send(
        string $recipient,
        string $subject,
        string $htmlBody,
        string $plainTextBody,
        string $attachmentName,
        string $attachmentContents
    ): void {
        $host = $this->requiredEnvironmentValue('SMTP_HOST');
        $fromAddress = $this->requiredEnvironmentValue('MAIL_FROM_ADDRESS');
        $portValue = $this->environmentValue('SMTP_PORT');
        if ($portValue === null || $portValue === '') {
            $portValue = '587';
        }
        $port = filter_var($portValue, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);
        $encryption = strtolower($this->environmentValue('SMTP_ENCRYPTION') ?: 'tls');
        $username = $this->environmentValue('SMTP_USERNAME') ?: '';
        $password = $this->environmentValue('SMTP_PASSWORD') ?: '';

        if ($port === false) {
            throw new RuntimeException('SMTP_PORT trebuie să fie un port valid.');
        }
        if (!in_array($encryption, ['tls', 'ssl', 'none'], true)) {
            throw new RuntimeException('SMTP_ENCRYPTION trebuie să fie tls, ssl sau none.');
        }
        if (($username === '') !== ($password === '')) {
            throw new RuntimeException('SMTP_USERNAME și SMTP_PASSWORD trebuie configurate împreună.');
        }
        if (filter_var($fromAddress, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('MAIL_FROM_ADDRESS trebuie să fie o adresă de email validă.');
        }

        try {
            $mailer = new PHPMailer(true);
            $mailer->isSMTP();
            $mailer->Host = $host;
            $mailer->Port = $port;
            $mailer->SMTPAuth = $username !== '';
            $mailer->Username = $username;
            $mailer->Password = $password;
            $mailer->Timeout = 15;
            $mailer->CharSet = PHPMailer::CHARSET_UTF8;

            if ($encryption === 'tls') {
                $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'ssl') {
                $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mailer->SMTPAutoTLS = false;
            }

            $mailer->setFrom(
                $fromAddress,
                $this->environmentValue('MAIL_FROM_NAME') ?: 'Atelier'
            );
            $mailer->addAddress($recipient);
            $mailer->isHTML(true);
            $mailer->Subject = $subject;
            $mailer->Body = $htmlBody;
            $mailer->AltBody = $plainTextBody;
            $mailer->addStringAttachment(
                $attachmentContents,
                $attachmentName,
                PHPMailer::ENCODING_BASE64,
                'application/pdf'
            );

            $mailer->send();
        } catch (PHPMailerException $exception) {
            throw new RuntimeException('SMTP nu a putut expedia mesajul.', 0, $exception);
        }
    }

    private function requiredEnvironmentValue(string $name): string
    {
        $value = $this->environmentValue($name);
        if ($value === null || trim($value) === '') {
            throw new RuntimeException($name . ' nu este configurată.');
        }

        return trim($value);
    }

    private function environmentValue(string $name): ?string
    {
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name);

        return is_string($value) ? $value : null;
    }
}
