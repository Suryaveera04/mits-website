<?php

namespace App\Mail;

use Illuminate\Http\Request;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Class SendContact.
 */
class SendContact extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var Request
     */
    public $request;
        
    /**
     * SendContact constructor.
     *
     * @param Request $request
     */
    public function __construct(request $request)
    {
       
        $this->request = $request;
        
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {    
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        return $this->to($fromAddress, $fromName)
            ->view('Mail.contact')
            ->text('Mail.contact-text')
            ->subject('Query From Home')
            ->from($fromAddress, $fromName)
            ->replyTo($fromAddress);
    }
}
