<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->logo,
            'currency' => $this->currency,
            'status' => $this->status,
            'role' => $this->when($this->pivot !== null, $this->pivot->role),
            'balance' => number_format((float) ($this->balance ?? 0), 2, '.', ''),
        ];
    }
}
