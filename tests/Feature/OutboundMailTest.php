<?php

namespace Tests\Feature;

use App\Mail\Transport\MultipartGraphTransport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class OutboundMailTest extends TestCase
{
    public function test_activation_email_prefers_html_and_keeps_a_copyable_text_link(): void
    {
        $url = 'https://kayiseit.com/reset-password/TOKEN?email=simon%40kayiseit.co.za';

        Mail::mailer('array')->send('emails.staff_account_activation', [
            'employee' => (object) [
                'first_name' => 'Simon',
                'job_title' => 'Business Developer',
                'email' => 'simon@kayiseit.co.za',
            ],
            'user' => (object) ['email' => 'simon@kayiseit.co.za'],
            'resetUrl' => $url,
            'deliveryEmail' => 'simon@kayiseit.co.za',
        ], function ($message) {
            $message->from('noreply@kayiseit.com', 'KAYISE IT')
                ->to('simon@kayiseit.co.za')
                ->subject('Activate your KAYISE IT staff account');
        });

        $email = $this->sentArrayMessage();
        $html = (string) $email->getHtmlBody();
        $text = (string) $email->getTextBody();
        $raw = $email->toString();

        $this->assertStringContainsString('Activate account', $html);
        $this->assertStringContainsString('href="'.$url.'"', $html);
        $this->assertStringNotContainsString('font-family:"', $html);
        $this->assertStringContainsString("Activate account\n".$url, $text);
        $this->assertStringNotContainsString('Activate account<http', $text);
        $this->assertLessThan(
            strpos($raw, 'Content-Type: text/html'),
            strpos($raw, 'Content-Type: text/plain')
        );
    }

    public function test_graph_mail_is_sent_as_mime_with_html_after_text(): void
    {
        config([
            'mail.from.address' => 'noreply@kayiseit.com',
            'mail.from.name' => 'KAYISE IT',
            'mail.mailers.microsoft-graph.from.address' => 'noreply@kayiseit.com',
            'mail.mailers.microsoft-graph.tenant_id' => 'test-tenant',
            'mail.mailers.microsoft-graph.client_id' => 'test-client',
            'mail.mailers.microsoft-graph.client_secret' => 'test-secret',
            'mail.mailers.microsoft-graph.access_token_ttl' => 3000,
        ]);
        Mail::purge('microsoft-graph');

        Http::preventStrayRequests();
        Http::fake([
            'https://login.microsoftonline.com/*' => Http::response([
                'access_token' => 'test-token',
                'expires_in' => 3600,
            ]),
            'https://graph.microsoft.com/*' => Http::response('', 202),
        ]);

        $transport = Mail::mailer('microsoft-graph')->getSymfonyTransport();
        $this->assertInstanceOf(MultipartGraphTransport::class, $transport);

        Mail::mailer('microsoft-graph')->raw('Hello from KAYISE IT https://kayiseit.com/hello', function ($message) {
            $message->from('noreply@kayiseit.com', 'KAYISE IT')
                ->to('simon@kayiseit.co.za')
                ->subject('Hello');
        });

        Http::assertSent(function ($request) {
            if (! str_contains($request->url(), '/sendMail')) {
                return false;
            }

            $type = $request->header('Content-Type')[0] ?? '';
            $this->assertStringStartsWith('text/plain', $type);

            $decoded = base64_decode(preg_replace('/\s+/', '', $request->body()) ?: '', true);
            $this->assertIsString($decoded);
            $this->assertStringContainsString('multipart/alternative', strtolower($decoded));
            $this->assertLessThan(
                stripos($decoded, 'content-type: text/html'),
                stripos($decoded, 'content-type: text/plain')
            );
            $this->assertStringContainsString('Hello from KAYISE IT', $decoded);
            $this->assertStringContainsString('https://kayiseit.com/hello', $decoded);
            $this->assertStringContainsString('<html', strtolower($decoded));
            $this->assertStringNotContainsString('<script', strtolower($decoded));

            return true;
        });
    }

    private function sentArrayMessage(): Email
    {
        $sent = Mail::mailer('array')->getSymfonyTransport()->messages()->last();
        $original = $sent->getOriginalMessage();
        $this->assertInstanceOf(Email::class, $original);

        return $original;
    }
}
