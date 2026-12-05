<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class BrevoTransport extends AbstractTransport
{
    public function __construct(protected string $apiKey)
    {
        parent::__construct();
    }

    /**
     * Send the given message via Brevo's HTTPS Transactional Email API (port 443).
     */
    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $from = $email->getFrom()[0] ?? new Address(
            (string) config('mail.from.address', 'urhpjasin@gmail.com'),
            (string) config('mail.from.name', 'UiTM NR Accommodation Portal')
        );

        $payload = [
            'sender' => array_filter([
                'email' => $from->getAddress(),
                'name' => $from->getName() ?: null,
            ]),
            'to' => $this->formatAddresses($email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];

        if ($cc = $this->formatAddresses($email->getCc())) {
            $payload['cc'] = $cc;
        }

        if ($bcc = $this->formatAddresses($email->getBcc())) {
            $payload['bcc'] = $bcc;
        }

        if ($replyTo = $email->getReplyTo()[0] ?? null) {
            $payload['replyTo'] = array_filter([
                'email' => $replyTo->getAddress(),
                'name' => $replyTo->getName() ?: null,
            ]);
        }

        if ($html = $email->getHtmlBody()) {
            $payload['htmlContent'] = is_resource($html) ? stream_get_contents($html) : (string) $html;
        }

        if ($text = $email->getTextBody()) {
            $payload['textContent'] = is_resource($text) ? stream_get_contents($text) : (string) $text;
        }

        $attachments = [];
        foreach ($email->getAttachments() as $attachment) {
            $filename = $attachment->getFilename() ?: 'attachment';
            $attachments[] = [
                'name' => $filename,
                'content' => base64_encode($attachment->getBody()),
            ];
        }
        if ($attachments !== []) {
            $payload['attachment'] = $attachments;
        }

        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
            'accept' => 'application/json',
        ])->timeout(15)->post('https://api.brevo.com/v3/smtp/email', $payload);

        if ($response->failed()) {
            throw new RuntimeException('Brevo API error (' . $response->status() . '): ' . $response->body());
        }
    }

    /**
     * Format Symfony Address objects for Brevo API payload.
     *
     * @param  array<int, Address>  $addresses
     * @return array<int, array<string, string>>
     */
    protected function formatAddresses(array $addresses): array
    {
        return array_values(array_map(function (Address $address) {
            return array_filter([
                'email' => $address->getAddress(),
                'name' => $address->getName() ?: null,
            ]);
        }, $addresses));
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
