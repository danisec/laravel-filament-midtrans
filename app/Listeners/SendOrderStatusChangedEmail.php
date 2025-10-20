<?php

namespace App\Listeners;

use App\Mail\OrderStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderStatusChangedEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusUpdated $event)
    {
        $order = $event->order;

        // Mengirim email menggunakan Mailable
        Mail::to($order->customer->email)->send(new OrderStatusChanged($order));
    }
}
