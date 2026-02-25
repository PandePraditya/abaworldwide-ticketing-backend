<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\TicketReplyStoreRequest;
use App\Http\Resources\Ticket\TicketReplyResource;
use App\Models\Ticket;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketReplyController extends Controller
{
    public function store(TicketReplyStoreRequest $request, $code)
    {
        $validated = $request->validated();

        $reply = DB::transaction(function () use ($validated, $request, $code) {

            $ticket = Ticket::where('code', $code)
                ->lockForUpdate()
                ->firstOrFail();

            $user = $request->user();

            // If ticket owner replies to completed ticket → reopen it
            if (
                $user->role === 'user' &&
                $ticket->isCompletedStatus($ticket->status)
            ) {
                $ticket->update([
                    'status' => 'in_progress',
                    'completed_at' => null,
                ]);
            }

            // Create reply (use validated)
            $reply = $ticket->ticketReplies()->create([
                'user_id' => $user->id,
                'content' => $validated['content'],
            ]);

            // Only admin can change status (validated ensures this)
            if (isset($validated['status'])) {

                $ticket->update([
                    'status' => $validated['status'],
                    'completed_at' => $ticket->isCompletedStatus($validated['status'])
                        ? now()
                        : null
                ]);
            }

            return $reply->load('user');
        });

        return response()->json([
            'message' => 'Reply added successfully',
            'data' => new TicketReplyResource($reply)
        ], 201);
    }
}
