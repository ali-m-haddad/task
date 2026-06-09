<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;

class ProductResource extends BaseResource
{
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'name'        => $this->name,
            'description' => $this->description,
            'image'       => $this->image ? Storage::disk('public')->url($this->image) : null,
            'assigned_users' => UserResource::collection($this->whenLoaded('assignedUsers')),
        ]);
    }
}
