<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordSend extends Mailable
{
    use Queueable, SerializesModels;
    use Queueable, SerializesModels;
    public $data;
    public $sub;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data, $sub)
    {
        $this->data =  $data;
        $this->sub =  $sub;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->sub)->view('mail.password_resend');
    }
}
