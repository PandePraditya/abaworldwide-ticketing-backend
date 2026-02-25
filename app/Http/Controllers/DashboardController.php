<?php

namespace App\Http\Controllers;

use App\Http\Resources\DashboardResource;
use App\Models\Ticket;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStatistic()
    {
        // Cache results for 60 seconds to reduce DB load
        $data = Cache::remember('dashboard.ticket.stats', 60, function () {

            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();

            // Base query for tickets created in the current month
            $query = Ticket::whereBetween('created_at', [$start, $end]);

            // Clone the query for each statistic to avoid modifying the original
            $total = (clone $query)->count();

            $active = (clone $query)
                ->whereNotIn('status', ['resolved', 'rejected'])
                ->count();

            $resolved = (clone $query)
                ->where('status', 'resolved')
                ->count();

            $avgResolution = (clone $query)
                ->where('status', 'resolved')
                ->whereNotNull('completed_at')
                ->get()
                ->avg(
                    fn($ticket) =>
                    $ticket->completed_at->diffInSeconds($ticket->created_at)
                ) ?? 0;

            $statusDistribution = (clone $query)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status');

            return [
                'total' => $total,
                'active' => $active,
                'resolved' => $resolved,
                'avg_resolution' => (int) $avgResolution,
                'status_distribution' => $statusDistribution,
            ];
        });

        return response()->json([
            'message' => 'Dashboard statistics fetched successfully',
            'data' => new DashboardResource($data)
        ]);
    }
}
