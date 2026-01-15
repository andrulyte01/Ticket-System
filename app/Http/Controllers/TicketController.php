<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Mail\TicketStatusChanged;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin' || $user->role === 'support') {
            $tickets = Ticket::with('category', 'user')->latest()->get();
        } else {
            $tickets = Ticket::with('category')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'new',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('comments.user', 'category', 'user');
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        if (auth()->id() !== $ticket->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $categories = Category::all();
        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (auth()->id() !== $ticket->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $ticket->update($request->only('title', 'description', 'category_id'));

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated.');
    }

    public function destroy(Ticket $ticket)
    {
        if (auth()->id() !== $ticket->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Ticket deleted.');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        if (!in_array(auth()->user()->role, ['support', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:new,in_progress,resolved,closed',
        ]);

        $ticket->update(['status' => $request->status]);

        Mail::to($ticket->user->email)->send(new TicketStatusChanged($ticket, $request->status));

        return back()->with('success', 'Status updated.');
    }

    public function reportPdf()
    {
        $tickets = Ticket::whereIn('status', ['new', 'in_progress'])->get();

        $pdf = Pdf::loadView('tickets.report', compact('tickets'));

        return $pdf->download('active_tickets.pdf');
    }
}