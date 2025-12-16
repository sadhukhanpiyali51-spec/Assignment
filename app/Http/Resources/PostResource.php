<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class PostResource extends JsonResource {
    public function toArray($request) {
        return [
            'id'=>$this->id,'title'=>$this->title,'content'=>$this->content,
            'author'=>new UserResource($this->whenLoaded('author')),'published_at'=>$this->published_at?->toIso8601String(),
            'created_at'=>$this->created_at->toIso8601String(),'updated_at'=>$this->updated_at->toIso8601String(),
        ];
    }
}
