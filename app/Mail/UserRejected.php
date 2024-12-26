<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserRejected extends Mailable
{
    use Queueable, SerializesModels;
    public $user, $message;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $message)
    {
        $this->user = $user;
        $this->message = $message;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'User Rejected',
        );
    }

    public function build()
    {
        return $this->from('tbeatz.feb@gmail.com', 'DICA')
                    ->subject('User Rejected')
                    ->markdown('emails.user-rejected')
                    ->with(['user' => $this->user, 'message' => $this->message]);
    }
}
