<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ExportReadyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $url;

    public function __construct($url)
    {
        $this->url = $url;
        Log::info('ExportReadyMail: Mail instance created with URL ' . $url);
    }

    public function build()
    {
        Log::info('ExportReadyMail: Building email with URL ' . $this->url);

        return $this->subject('Students Export Ready')
            ->html("Your student records export is ready");
    }
}

