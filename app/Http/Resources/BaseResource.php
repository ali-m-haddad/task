<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => isset($this->id) ? $this->id : null,
            "created_at" => isset($this->created_at) ? $this->created_at : null,
            "updated_at" => isset($this->updated_at) ? $this->updated_at : null,
            "formatted_created_at" => isset($this->created_at) && $this->created_at ? optional($this->created_at)->toFormattedDateString() : null,
        ];
    }
}
