<?php

namespace App\Mail;

use App\Models\ChristmasOffer;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ChristmasOfferMail extends Mailable
{
    public function __construct(public ChristmasOffer $offer) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '🎄 See your website dressed for Christmas');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.christmas-offer');
    }
}
