<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class VerifyMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $email,$name,$message;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email,$message,$name)
    {
        $this->email = $email;
        $this->message = $message;
        $this->name = $name;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $code = random_int(100000,999999);
        $email = $this->email;
        $name = $this->name;
        $text = $this->message;
        Cache::put($this->email,$code,now()->addMinutes(2));
        logger("Your verify code is ".Cache::get($this->name));

        return $this->view('auth.Mail',compact('code','name','text'));
    }
}
