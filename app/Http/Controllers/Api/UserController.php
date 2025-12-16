<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    public function me(Request $request){ return new UserResource($request->user()); }
    public function update(UpdateProfileRequest $request){ $u=$request->user(); $u->update($request->validated()); return new UserResource($u); }
}