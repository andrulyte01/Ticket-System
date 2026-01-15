<?php
namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketCommentAdded extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $comment;

    public function __construct(Ticket $ticket, TicketComment $comment)
    {
        $this->ticket = $ticket;
        $this->comment = $comment;
    }

    public function build()
    {
        return $this->subject('New comment on your ticket')
                    ->view('emails.ticket_comment_added');
    }
}


// namespace App\Mail;
// use App\Models\Ticket;  
// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Mail\Mailable;
// use Illuminate\Mail\Mailables\Content;
// use Illuminate\Mail\Mailables\Envelope;
// use Illuminate\Queue\SerializesModels;

// class TicketCommentAdded extends Mailable
// {
//     use Queueable, SerializesModels;

//     public $ticket;
//     public $newStatus;

    
//     public function __construct()
//     {
//         $this->ticket = $ticket;
//         $this->newStatus = $newStatus;

//     }

//     public function build()
//     {
//         return $this->subject('Your ticket status has changed')
//                     ->view('emails.ticket_status_changed');
//     }

//     /**
//      * Get the message envelope.
//      */
//     public function envelope(): Envelope
//     {
//         return new Envelope(
//             subject: 'Ticket Comment Added',
//         );
//     }

//     /**
//      * Get the message content definition.
//      */
//     public function content(): Content
//     {
//         return new Content(
//             view: 'view.name',
//         );
//     }

//     /**
//      * Get the attachments for the message.
//      *
//      * @return array<int, \Illuminate\Mail\Mailables\Attachment>
//      */
//     public function attachments(): array
//     {
//         return [];
//     }
// }
