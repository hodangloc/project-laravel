<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailNotify extends Mailable
{
    use Queueable, SerializesModels;

    public $data = [];
    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /** 
     * Build the message.
     * 
     * @return $this
     */
    public function build()
    {
       return $this->from('hodangloc303@gmail.com', "Order")
                    ->subject($this->data['subject'])
                    ->view("frontend.emails.index")
                    ->with("data", $this->data);
    }
}
