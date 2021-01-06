<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\EmailTemplate;
use App\User; 
use Illuminate\Support\Facades\Crypt;

class CherryMailer extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $subject;
    public $template_body;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, $id = 1, $status='')
    {
        $this->user = $user;
        $status = ($status!='') ? $status : $user->status;
        $remarks= ($user->remarks) ? $user->remarks : '';
        $video_meeting_link= ($user->video_meeting_link) ? $user->video_meeting_link : '';
        $email_template = EmailTemplate::findOrFail($id);
        $this->subject = $email_template->subject;
        $this->template_body = $email_template->template_body;
        $this->template_body = str_replace("[%USER%]", $user->first_name, $this->template_body);
        $this->template_body = str_replace("[%COMPANY%]", $user->first_name, $this->template_body);
        $verify_link = base64_encode($user->email."|".time());
        /* echo $verify_link;
        $dec_link = Crypt::decryptString($verify_link);
        echo $dec_link;exit; */
        $this->template_body = str_replace("[%VERIFY_LINK%]", $verify_link, $this->template_body);
        $this->template_body = str_replace("[%STATUS%]", $status, $this->template_body);
        $this->template_body = str_replace("[%REMARKS%]", $remarks, $this->template_body);
        $this->template_body = str_replace("[%METTING_LINK%]", $video_meeting_link, $this->template_body);
        //echo $this->template_body;exit;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)
        ->view('mailable.cherry');
    }
}
