<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if($request->has("full")) {
            return [
                "id" => $this->id,
                "name" => $this->name,
                "image" => $this->image,
                'imageName' => $this->imageName,
                'imageUrl' => $this->imageUrl,
                'imageHtml' => $this->imageHtml,
                "created_at" => $this->created_at->format("Y-m-d"),
            ];
        } else {
            return [
                "id" => $this->id,
                "name" => $this->name,
                "image" => $this->image,
                'imageName' => $this->imageName,
                'imageUrl' => $this->imageUrl,
                'imageHtml' => $this->imageHtml,
                "created_at" => $this->created_at->format("Y-m-d"),
            ];
        }
    }
}
