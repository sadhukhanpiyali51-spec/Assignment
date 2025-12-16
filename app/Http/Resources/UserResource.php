<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class UserResource extends JsonResource {
    public function toArray($request){
        return ['id'=>$this->id,'name'=>$this->name,'email'=>$this->when($request->user() && $request->user()->id===$this->id,$this->email),'roles'=>method_exists($this,'getRoleNames')?$this->getRoleNames():[]];
    }
}
