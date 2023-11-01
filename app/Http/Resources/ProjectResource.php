<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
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
                "slug" => $this->slug,
                "image" => $this->image,
                'imageName' => $this->imageName,
                'imageUrl' => $this->imageUrl,
                'imageHtml' => $this->imageHtml,
                "description" => $this->description,
                "is_private" => $this->is_private,
                "github_url" => $this->github_url,
                "demo_url" => $this->demo_url,
                "created_at" => $this->created_at->format("Y-m-d"),
            ];
        } else {
            return [
                "id" => $this->id,
                "name" => $this->name,
                "slug" => $this->slug,
                "image" => $this->image,
                'imageName' => $this->imageName,
                'imageUrl' => $this->imageUrl,
                'imageHtml' => $this->imageHtml,
                "github_url" => $this->github_url,
                "demo_url" => $this->demo_url,
                "created_at" => $this->created_at->format("Y-m-d"),
            ];
        }
    }
}
