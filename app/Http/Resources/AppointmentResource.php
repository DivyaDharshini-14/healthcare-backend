<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'service' => $this->service?->title,
            'doctor' => $this->doctor?->name,
            'date' => $this->date,
            'time' => $this->time,
            'status' => $this->status,
        ];
    }
}
