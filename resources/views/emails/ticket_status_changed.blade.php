<p>Hello {{ $ticket->user->name }},</p>

<p>The status of your ticket <strong>{{ $ticket->title }}</strong> has been updated.</p>

<p>New status: <strong>{{ $newStatus }}</strong></p>

<p>Thank you.</p>