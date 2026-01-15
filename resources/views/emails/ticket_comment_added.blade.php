<p>Hello {{ $ticket->user->name }},</p>

<p>A new comment has been added to your ticket <strong>{{ $ticket->title }}</strong>:</p>

<p>{{ $comment->comment }}</p>

<p>Thank you.</p>