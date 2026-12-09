<?php

namespace App\Mail\Transport;

use App\Services\Mail\GraphMimeMailer;
use App\Support\Letterhead;
use App\Support\SafeOutboundMail;
use Illuminate\Support\Facades\Mail;
use InnoGE\LaravelMsGraphMail\Exceptions\ConfigurationInvalid;
use InnoGE\LaravelMsGraphMail\Exceptions\ConfigurationMissing;
use InnoGE\LaravelMsGraphMail\MicrosoftGraphTransport;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\MessageConverter;

class MultipartGraphTransport extends MicrosoftGraphTransport
{
    public static function register(): void
    {
        Mail::extend('microsoft-graph', function (array $config): self {
            if (blank($config['from']['address'] ?? null)) {
                throw new ConfigurationMissing('from.address');
            }

            $accessTokenTtl = $config['access_token_ttl'] ?? 3000;
            if (! is_int($accessTokenTtl)) {
                throw new ConfigurationInvalid('access_token_ttl', $accessTokenTtl);
            }

            return new self(new GraphMimeMailer(
                tenantId: self::requireString($config, 'tenant_id'),
                clientId: self::requireString($config, 'client_id'),
                clientSecret: self::requireString($config, 'client_secret'),
                accessTokenTtl: $accessTokenTtl,
            ));
        });
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        SafeOutboundMail::apply($email, Letterhead::fontStack('email'));

        if (! $this->microsoftGraphApiService instanceof GraphMimeMailer) {
            parent::doSend($message);

            return;
        }

        $from = $message->getEnvelope()->getSender()->getAddress();
        $this->microsoftGraphApiService->sendMime($from, $email->toString());
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected static function requireString(array $config, string $key): string
    {
        if (! array_key_exists($key, $config)) {
            throw new ConfigurationMissing($key);
        }

        $value = $config[$key];
        if (! is_string($value) || $value === '') {
            throw new ConfigurationInvalid($key, $value);
        }

        return $value;
    }
}
