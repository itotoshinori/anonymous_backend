<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;
    public object $send_mails;
    public bool $is_public;

    /**
     * Create a new message instance.
     */
    public function __construct(object $send_mails, bool $is_public)
    {
        $this->send_mails = $send_mails;
        $this->is_public = $is_public;
    }

    /**
     * Get the message content definition.
     */
    public function build()
    {
        return $this->subject('ホームページから問い合わせ')
            ->view('emails.mail_content') 
            ->with([
                'send_mails' => $this->send_mails,
                'is_public' => $this->is_public,
            ]);
    }
}
