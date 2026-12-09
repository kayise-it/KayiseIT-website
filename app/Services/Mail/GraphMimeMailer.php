<?php

namespace App\Services\Mail;

use Illuminate\Http\Client\Response;
use InnoGE\LaravelMsGraphMail\Services\MicrosoftGraphApiService;

class GraphMimeMailer extends MicrosoftGraphApiService
{
    /**
     * Graph's JSON sendMail accepts only one body. A MIME body can carry
     * text/plain and then text/html, which is what Gmail treats as HTML.
     */
    public function sendMime(string $from, string $mime): Response
    {
        $encoded = rtrim(chunk_split(base64_encode($mime), 76, "\r\n"), "\r\n");

        return $this->getBaseRequest()
            ->withBody($encoded, 'text/plain')
            ->post('/users/'.$from.'/sendMail')
            ->throw();
    }
}
