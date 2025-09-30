<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cart;
    public $total;
    public $orderDate;

    public function __construct($cart, $total)
    {
        $this->cart = $cart;
        $this->total = $total;
        $this->orderDate = now()->format('F j, Y g:i A');
    }

    public function build()
    {
        return $this->from('davemagno3011@gmail.com', 'Your Bakery Shop')
                    ->subject('Your Purchase Receipt - Order Confirmed')
                    ->view('emails.receipt');
    }
}
