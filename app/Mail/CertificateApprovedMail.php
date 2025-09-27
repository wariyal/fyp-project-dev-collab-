<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf; // <- Make sure you installed barryvdh/laravel-dompdf

class CertificateApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $certificate;

    /**
     * Create a new message instance.
     */
    public function __construct($certificate)
    {
        $this->certificate = $certificate;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        // Generate PDF from blade template
        $pdf = Pdf::loadView('pdf.certificate', ['data' => $this->certificate]);

        return $this->subject('Your Project Completion Certificate')
                    ->view('emails.certificate') // email content view
                    ->with(['data' => $this->certificate])
                    ->attachData($pdf->output(), 'certificate.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}
