<?php

namespace App\Listeners;

use App\Events\EventRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEventRegistationEmail implements ShouldQueue
{
    use InteractsWithQueue;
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
    public function handle(EventRegistered $event): void
    {
        $user = $event->eventDetails['user'];

        // send mail
        Mail::to($user->email)->send(new \App\Mail\EventRegistrationMail($event->eventDetails));
    }
}
