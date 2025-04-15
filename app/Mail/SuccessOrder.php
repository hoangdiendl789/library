<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuccessOrder extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $data, $carts;
    public function __construct($carts, $data)
    {
        $this->carts = $carts;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(ENV('MAIL_FROM_ADDRESS'))
        ->subject('Hoá đơn đặt hàng')
        ->with(['carts' => $this->carts,'data'=> $this->data ])
        ->view('Email.success_order');
    }
}
