<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Notifications\TicketStatusUpdated;



class TicketsController extends Controller
{



    public function index(Request $request)
    {
        $user = $request->user();
        $projectName = $request->input('project_name');

        $query = Ticket::with(['project', 'user', 'client', 'support', 'replies.user']);

        if ($user->role === 'client') {
            $query->whereHas('project', function ($q) use ($user, $projectName) {
                $q->where('client_id', $user->id);
                if ($projectName) {
                    $q->where('name', 'like', '%' . $projectName . '%');
                }
            });
        } else {
            if ($projectName) {
                $query->whereHas('project', function ($q) use ($projectName) {
                    $q->where('name', 'like', '%' . $projectName . '%');
                });
            }
        }

        $tickets = $query->orderBy('updated_at', 'desc')->get()->map(function ($ticket) {
            if ($ticket->ticket_attachments) {
                $ticket->ticket_attachments_url = Storage::url($ticket->ticket_attachments);
            }
            return $ticket;
        });

        return response()->json([
            'success' => true,
            'message' => 'Tickets retrieved successfully.',
            'data' => $tickets
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:High Priority,Medium Priority,Low,Non-Critical Priority',
            'ticket_type' => 'required|string|max:255',
            'ticket_attachments' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx,zip|max:2048',
        ]);

        $project = Project::where('id', $request->project_id)
            ->where('client_id', $user->id)
            ->first();

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to add a ticket to this project.'
            ], 403);
        }

        $attachmentPath = null;
        if ($request->hasFile('ticket_attachments')) {
            $attachmentPath = $request->file('ticket_attachments')->store('attachments', 'public');
        }

        $ticket = Ticket::create([
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'ticket_type' => $request->ticket_type,
            'ticket_attachments' => $attachmentPath,
            'client_id' => $user->id,
        ]);

        if ($ticket->ticket_attachments) {
            $ticket->ticket_attachments_url = Storage::url($ticket->ticket_attachments);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ticket created successfully.',
            'data' => $ticket
        ], 201);
    }

    public function show($id, Request $request)
    {
        $user = $request->user();

        $ticket = Ticket::with(['project', 'replies.user', 'client', 'support'])->findOrFail($id);

        if ($user->role === 'client' && $ticket->project->client_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this ticket.'
            ], 403);
        }

        // Process attachments to ensure they're properly formatted
        if ($ticket->ticket_attachments) {
            try {
                $attachments = json_decode($ticket->ticket_attachments, true);
                if (is_array($attachments)) {
                    $ticket->ticket_attachments = $attachments;
                } else {
                    // If it's a single file path (old format)
                    $ticket->ticket_attachments = [$ticket->ticket_attachments];
                }
            } catch (\Exception $e) {
                // If JSON decode fails, treat as single file
                $ticket->ticket_attachments = [$ticket->ticket_attachments];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Ticket details retrieved successfully.',
            'data' => $ticket
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();
        if ($user->role !== 'support') {
            return response()->json([
                'success' => false,
                'message' => 'Only support members can update ticket status.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|string|in:open,closed,pending'
        ]);

        $ticket = Ticket::with('client')->findOrFail($id);
        $ticket->status = $request->status;
        $ticket->save();

        // Send notification to the ticket owner
        if ($ticket->client) {
            $ticket->client->notify(new TicketStatusUpdated($ticket));
        }

        return response()->json([
            'success' => true,
            'message' => 'Ticket status updated successfully.',
            'data' => $ticket
        ]);
    }
    public function destroy($id, Request $request)
    {
        try {
            $user = $request->user();
            $ticket = Ticket::findOrFail($id);

            // فقط العملاء يمكنهم حذف التذاكر، والتذاكر المغلقة لا يمكن حذفها
            if ($user->role !== 'client') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only clients can delete tickets.'
                ], 403);
            }

            if ($ticket->status === 'closed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete closed tickets.'
                ], 403);
            }

            // حذف المرفقات من التخزين إن وجدت
            if ($ticket->ticket_attachments) {
                try {
                    $attachments = is_array($ticket->ticket_attachments)
                        ? $ticket->ticket_attachments
                        : json_decode($ticket->ticket_attachments, true);

                    if (is_array($attachments)) {
                        foreach ($attachments as $attachment) {
                            Storage::disk('public')->delete($attachment);
                        }
                    } else {
                        Storage::disk('public')->delete($ticket->ticket_attachments);
                    }
                } catch (\Exception $e) {
                    // تجاهل الخطأ واستمر في حذف التذكرة
                }
            }

            $ticket->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ticket deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete ticket: ' . $e->getMessage()
            ], 500);
        }
    }

}
