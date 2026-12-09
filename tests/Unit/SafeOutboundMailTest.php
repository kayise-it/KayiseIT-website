<?php

namespace Tests\Unit;

use App\Support\Letterhead;
use App\Support\SafeOutboundMail;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mime\Email;

class SafeOutboundMailTest extends TestCase
{
    public function test_font_family_cannot_close_a_style_attribute(): void
    {
        $family = Letterhead::quoteFamily('Montserrat"; background:url(https://evil.test)');

        $this->assertSame("'Montserrat background:url(https://evil.test)'", $family);
        $this->assertStringNotContainsString('"', $family);

        $html = '<body style="font-family:'.$family.';">';
        $this->assertSame('<body style="font-family:\'Montserrat background:url(https://evil.test)\';">', $html);
    }

    public function test_html_message_gains_a_plain_link_and_drops_scripts(): void
    {
        $url = 'https://kayiseit.com/reset-password/TOKEN?email=simon%40kayiseit.co.za';
        $email = (new Email())->html(
            '<html><body style="font-family:&quot;Montserrat&quot;;">'
            .'<a href="'.$url.'" onclick="alert(1)">Activate account</a>'
            .'<script>alert(1)</script>'
            .'<a href="javascript:alert(1)">bad</a>'
            .'</body></html>'
        );

        SafeOutboundMail::apply($email);

        $html = (string) $email->getHtmlBody();
        $text = (string) $email->getTextBody();

        $this->assertStringContainsString('href="'.$url.'"', $html);
        $this->assertStringNotContainsString('<script', strtolower($html));
        $this->assertStringNotContainsString('javascript:', strtolower($html));
        $this->assertStringNotContainsString('onclick', strtolower($html));
        $this->assertStringContainsString("Activate account\n".$url, $text);
        $this->assertStringNotContainsString('Activate account<', $text);
        $this->assertStringNotContainsString('<', $text);
    }

    public function test_plain_message_is_wrapped_as_html_with_escaped_text(): void
    {
        $email = (new Email())->text("Hello <script>alert(1)</script>\nhttps://kayiseit.com/start");

        SafeOutboundMail::apply($email, "Aptos, Calibri, 'Segoe UI', Arial, sans-serif");
        $email->from('noreply@kayiseit.com')->to('simon@kayiseit.co.za')->subject('Hello');

        $html = (string) $email->getHtmlBody();
        $text = (string) $email->getTextBody();

        $this->assertStringContainsString('<html', strtolower($html));
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('href="https://kayiseit.com/start"', $html);
        $this->assertStringNotContainsString('<script', strtolower($html));
        $this->assertStringContainsString('Hello <script>alert(1)</script>', $text);
        $this->assertLessThan(
            strpos($email->toString(), 'Content-Type: text/html'),
            strpos($email->toString(), 'Content-Type: text/plain')
        );
    }

    public function test_an_existing_plain_text_copy_is_kept(): void
    {
        $email = (new Email())
            ->html('<p>Hello <a href="https://kayiseit.com">KAYISE IT</a></p>')
            ->text("Hello\nhttps://kayiseit.com\n");

        SafeOutboundMail::apply($email);

        $this->assertSame("Hello\nhttps://kayiseit.com\n", $email->getTextBody());
    }
}
