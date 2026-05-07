<?php

namespace App\Mail;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class NewPostMail extends Mailable
{
    use Queueable, SerializesModels;

    // Սահմանում ենք հանրային (public) փոփոխական,
    // որպեսզի այն ավտոմատ հասանելի լինի Blade template-ում
    public $post;

    /**
     * Create a new message instance.
     */
    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    /**
     * Նամակի վերնագիրը (Subject)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Նոր հոդված: ' . $this->post->title,
        );
    }

    /**
     * Նամակի դիզայնը (Blade view)
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.posts.created', // Սա այն ֆայլն է, որտեղ գրվելու է HTML-ը
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
