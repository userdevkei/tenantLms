<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminImportReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $report;
    public $summaryMessage;
    public $userName;

    /**
     * Create a new message instance.
     *
     * @param array $report The import report data
     * @param string $summaryMessage Summary message
     * @param string $userName Name of report requester
     */
    public function __construct($report, $summaryMessage, $userName)
    {
        $this->report = $report;
        $this->summaryMessage = $summaryMessage;
        $this->userName = $userName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Student Import Completed - Report')
            ->view('emails.admin_import_report');
    }
}
