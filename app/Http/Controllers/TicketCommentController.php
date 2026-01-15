<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Mail\TicketCommentAdded;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class TicketCommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        // Tik support arba admin gali komentuoti
        if (!in_array(auth()->user()->role, ['support', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'comment' => 'required|string',
        ]);

        // Sukuriame komentarą ir išsaugome į kintamąjį
        $comment = TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        // Siunčiame el. laišką ticket savininkui
        Mail::to($ticket->user->email)->send(new TicketCommentAdded($ticket, $comment));

        return back()->with('success', 'Comment added.');
    }
}