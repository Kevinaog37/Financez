<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'description' => $this->description,
            'occurred_on' => $this->occurred_on->toDateString(),
            'created_at' => $this->created_at->toISOString(),
            'entries' => $this->entries->map(fn ($entry) => [
                'id' => $entry->id,
                'account_id' => $entry->account_id,
                'account_name' => $entry->account->name,
                'direction' => $entry->direction,
                'amount' => $entry->amount,
            ])->values(),
        ];
    }
}
