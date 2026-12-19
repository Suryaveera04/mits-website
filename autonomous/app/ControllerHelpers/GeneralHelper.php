<?php
namespace App\ControllerHelpers;
use View;
use Mail;

class GeneralHelper
{
	
	
	public static function tablereservationlink($url)
	{
		 View::share ('reservation', $url);
	}
	public static function fooddeliverylink($url)
	{
        View::share ('delivery', $url);
	}
	public static function sendMails($path, $data, $to, $subject)
    {

        Mail::send([], [], function ($message) use ($path, $to, $subject) {
            $message->to($to)
                ->subject($subject)
                
                ->setBody($path, 'text/html');
        });
    }
    public static function sendMail($path, $data, $to, $subject)
    {
        
        Mail::send($path, $data, function ($message) use ($to, $subject) {
            $message->to($to)->subject($subject);
        });
    }
    public static function sendMailWithCC($path, $data, $to, $cc,$subject)
    {
        
        Mail::send($path, $data, function ($message) use ($to, $cc,$subject) {
            $message->to($to)
            ->cc($cc)
            ->subject($subject);
        });
    }
    public static function sendMailWithFromName($path, $data, $from, $fromname, $to, $subject)
    {
        //dd($path,$data,$from,$fromname,$to,$subject);
        Mail::send($path, $data, function ($message) use ($from, $fromname, $to, $subject) {
            
            $message->from($from, $fromname)->to($to)->subject($subject);
        });
    }

    
}



?>