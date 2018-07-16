<?php

namespace App\Mail\Frontend;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Http\Requests\Request;
use Illuminate\Queue\SerializesModels;

/**
 * Class SendContact.
 */
class SendOffer extends Mailable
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
    public function __construct($offer)
    {
        $this->request = $offer;
        dd($offer->toArray());
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        dd($this->all());
        return $this->to(config('mail.from.address'), config('mail.from.name'))
            ->view('frontend.mail.contact')
            ->text('frontend.mail.contact-text')
            ->subject(trans('strings.emails.contact.subject', ['app_name' => app_name()]))
            ->from($this->request->email, $this->request->name)
            ->replyTo($this->request->email, $this->request->name);
    }
}
