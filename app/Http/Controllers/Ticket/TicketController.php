<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\TicketStoreRequest;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $perPage = min((int) $request->input('per_page', 10), 50);

        $tickets = Ticket::query()
            ->with('user')
            ->visibleTo($user)
            ->search($request->search)
            ->filterStatus($request->status)
            ->filterPriority($request->priority)
            ->sort($request->sort, $request->direction)
            ->paginate($perPage);

        return response()->json([
            'message' => 'Tickets fetched successfully',
            'data' => TicketResource::collection($tickets),
            'pagination' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ]
        ]);
    }

    public function store(TicketStoreRequest $request)
    {
        // transaction not really needed but it's a good practice to ensure data integrity
        $ticket = DB::transaction(function () use ($request) {

            return Ticket::create([
                'user_id' => $request->user()->id,
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
            ]);
        });

        return response()->json([
            'message' => 'Ticket created successfully',
            'data' => new TicketResource($ticket)
        ], 201);
    }

    // Showing a specific ticket
    public function show(Request $request, $code)
    {
        $user = $request->user();

        $ticket = Ticket::with('user', 'ticketReplies.user') // add the .user avoiding n+1 problem
            ->where('code', $code)
            ->firstOrFail();

        // check if auth user can view this ticket
        $ticket->authorizeView($user);

        return response()->json([
            'message' => 'Ticket fetched successfully',
            'data' => new TicketResource($ticket)
        ]);
    }
}
