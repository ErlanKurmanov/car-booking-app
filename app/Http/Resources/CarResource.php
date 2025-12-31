<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'model' => $this->model,
            'license_plate' => $this->license_plate,
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ],
            'driver' => [
                'name' => $this->driver->name,
                'phone' => $this->driver->phone,
            ],
        ];
    }
}
