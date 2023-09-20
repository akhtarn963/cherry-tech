<?php

namespace App\Mail;

use App\EmailTemplate;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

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
    public function __construct(User $user, $id = 1, $status = '')
    {
        $this->user = $user;
        $status = ($status != '') ? $status : $user->status;
        $remarks = ($user->remarks) ? $user->remarks : '';
        $video_meeting_link = ($user->video_meeting_link) ? $user->video_meeting_link : '';
        $meeting_date = ($user->meeting_date) ? $user->meeting_date : '';
        $meeting_time = ($user->meeting_time) ? $user->meeting_time : '';
        $number_of_cards = ($user->number_of_cards) ? $user->number_of_cards : '';
        $refference_no = ($user->refference_no) ? $user->refference_no : '';
        $last_four_digits = ($user->last_four_digits) ? $user->last_four_digits : '';
        $ticket_id = ($user->ticket_id) ? $user->ticket_id : '';
        $category = ($user->category) ? $user->category : '';

        $type = ($user->type) ? $user->type : '';
        $crypto_network = ($user->crypto_network) ? $user->crypto_network : '';
        $receiving_address = ($user->receiving_address) ? $user->receiving_address : '';
        $amount = ($user->amount) ? $user->amount : '';
        $service_charge = ($user->service_charge) ? $user->service_charge : '';
        $service_charges_value = ($user->service_charges_value) ? $user->service_charges_value : '';
        $amount_received = ($user->amount_received) ? $user->amount_received : '';
        $amount_received_usd = ($user->amount_received_usd) ? $user->amount_received_usd : '';
        $card_number = ($user->card_number) ? $user->card_number : '';
        $transaction_hash = ($user->transaction_hash) ? $user->transaction_hash : '';
        $sending_wallet_address = ($user->sending_wallet_address) ? $user->sending_wallet_address : '';
        $one_time_password = ($user->one_time_password) ? htmlspecialchars($user->one_time_password) : '';

        $table = '
                <table border="0" width="100%">
                    <tr>
                        <td width="50%" style="font-weight:bold">Crypto Type:</td>
                        <td width="50%">' . $type . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Network:</td>
                        <td width="50%">' . $crypto_network . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Receiving Address:</td>
                        <td width="50%">' . $receiving_address . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Amex Card:</td>
                        <td width="50%">' . $card_number . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Crypto Amount Send(USDT):</td>
                        <td width="50%">' . $amount . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Service Charges(' . $service_charge . '%[USDT]):</td>
                        <td width="50%">' . $service_charges_value . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Crypto Amount Received(USDT):</td>
                        <td width="50%">' . $amount_received . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Fiat Amount Received(USD):</td>
                        <td width="50%">' . $amount_received_usd . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Transaction Hash:</td>
                        <td width="50%">' . $transaction_hash . '</td>
                    </tr>
                    <tr>
                        <td width="50%" style="font-weight:bold">Sending Wallet Address:</td>
                        <td width="50%">' . $sending_wallet_address . '</td>
                    </tr>
                </table>
        ';

        //get template
        $email_template = EmailTemplate::findOrFail($id);
        // replace data in template
        $this->subject = $email_template->subject;
        $this->subject = str_replace("[%CATEGORY%]", $category, $this->subject);
        $this->subject = str_replace("[%TICKETID%]", $ticket_id, $this->subject);

        $this->template_body = $email_template->template_body;
        $this->template_body = str_replace("[%USER%]", $user->first_name, $this->template_body);
        $this->template_body = str_replace("[%EMAIL%]", $user->email, $this->template_body);
        $this->template_body = str_replace("[%COMPANY%]", $user->first_name, $this->template_body);
        $verify_link = base64_encode($user->email . "|" . time());
        /* echo $verify_link;
        $dec_link = Crypt::decryptString($verify_link);
        echo $dec_link;exit; */
        $this->template_body = str_replace("[%VERIFY_LINK%]", $verify_link, $this->template_body);
        $this->template_body = str_replace("[%STATUS%]", $status, $this->template_body);
        $this->template_body = str_replace("[%REMARKS%]", $remarks, $this->template_body);
        $this->template_body = str_replace("[%METTING_LINK%]", $video_meeting_link, $this->template_body);
        $this->template_body = str_replace("[%DATE%]", $meeting_date, $this->template_body);
        $this->template_body = str_replace("[%TIME%]", $meeting_time, $this->template_body);
        $this->template_body = str_replace("[%APPLICANT%]", $user->first_name, $this->template_body);
        $this->template_body = str_replace("[%NUMBER_OF_CARDS%]", $number_of_cards, $this->template_body);
        $this->template_body = str_replace("[%REFFERENCE_NO%]", $refference_no, $this->template_body);
        $this->template_body = str_replace("[%LAST_FOUR_DIGIT%]", $last_four_digits, $this->template_body);
        $this->template_body = str_replace("[%CRYPTO_TOP_UP_DATA%]", $table, $this->template_body);
        $this->template_body = str_replace("[%ONE_TIME_PASSWORD%]", $one_time_password, $this->template_body);
        $this->template_body = str_replace("[%CARD_NUMBER%]", $card_number, $this->template_body);

        //zecho $this->template_body;exit;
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
