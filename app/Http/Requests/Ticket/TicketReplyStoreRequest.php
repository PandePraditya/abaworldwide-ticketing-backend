<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Ticket;

class TicketReplyStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        $ticket = Ticket::where('code', $this->route('code'))->first();

        if (!$ticket) {
            return false;
        }

        return $user->isAdmin() || $user->id === $ticket->user_id;
    }

    public function rules(): array
    {
        $user = $this->user();

        $rules = [
            'content' => ['required', 'string'],
        ];

        if ($user->isAdmin()) {

            $rules['status'] = [
                'sometimes',
                Rule::in(['open', 'in_progress', 'resolved', 'rejected']),
            ];

        }

        return $rules;
    }
}
