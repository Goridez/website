<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Notifications\UserdocNotification;
use App\Events\UserdocUpload;


use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class ProcessUserDocuments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userInfo; 

    public function __construct($userInfo)
    {
        $this->userInfo = $userInfo; 
    }

    public function handle(): void
    {
        event(new UserdocUpload((object)$this->userInfo));

        $notificationData = [
            'user' => [
                'first_name' => $this->userInfo['first_name'],
                'last_name' => $this->userInfo['last_name'],
                'email' => $this->userInfo['email'],
            ]
        ];
 
        

        $adminRole = Sentinel::findRoleBySlug('admin');
        $admins = $adminRole->users()->get();

        foreach ($admins as $admin) {
            $admin->notify(new UserdocNotification($notificationData));
        }
 
        Mail::send('emails.document.recieved', ['user' => $this->userInfo  ],
         function ($message){
                $message->to($this->userInfo['email'], $this->userInfo['first_name'] . ' ' . $this->userInfo['last_name'])
                    ->subject('Goridez - Documents Recieved');
            });



        Mail::send('emails.admin.document', [
               'user' => $this->userInfo
             ],
        function ($message) {
            $message->to('gorideznortheast@gmail.com', 'Goridez Admin')
                    ->subject('New Document Uploaded - Requires Review');
        });






        
    }
}