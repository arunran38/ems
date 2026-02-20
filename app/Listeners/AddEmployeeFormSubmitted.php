<?php

namespace App\Listeners;

use App\Events\SubmitAddEmployeeForm;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Notifications\NotifyAdmin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;


class AddEmployeeFormSubmitted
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
    public function handle(SubmitAddEmployeeForm $event): void
    {
        $validatedData = $event->validatedData;

        // Send an email notification to the admin
        Notification::route('mail',$validatedData['name']. '<'.$validatedData['email'].'>')->notify(new NotifyAdmin($validatedData));
    }
}
