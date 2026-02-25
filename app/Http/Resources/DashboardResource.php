<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total_tickets' => $this['total'],
            'active_tickets' => $this['active'],
            'resolved_tickets' => $this['resolved'],
            'avg_resolution_time_seconds' => $this['avg_resolution'],
            'status_distribution' => $this['status_distribution'],
        ];
    }
}
