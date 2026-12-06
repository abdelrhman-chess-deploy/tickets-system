<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketReplyController extends Controller
{

    public function index($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        $replies = $ticket->replies()->with('user')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $replies
        ]);
    }


 public function store(Request $request, $ticketId)
{
    $request->validate([
        'message' => 'required|string',
    ]);

    $ticket = Ticket::findOrFail($ticketId);

    if ($ticket->status === 'closed') {
        return response()->json([
            'success' => false,
            'message' => 'Cannot reply to a closed ticket.'
        ], 403);
    }

    $reply = TicketReply::create([
        'ticket_id' => $ticket->id,
        'user_id' => Auth::id(),
        'message' => $request->message,
    ]);

    return response()->json([
        'success' => true,
        'data' => $reply->load('user')
    ]);
}


    public function update(Request $request, $id)
    {
        $reply = TicketReply::findOrFail($id);

        if ($reply->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $reply->update([
            'message' => $request->message
        ]);

        return response()->json([
            'success' => true,
            'data' => $reply
        ]);
    }


    public function destroy($id)
    {
        $reply = TicketReply::findOrFail($id);

        if ($reply->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $reply->delete();

        return response()->json(['success' => true, 'message' => 'Reply deleted']);
    }
}
