<?php
namespace App\Http\Requests\Api;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateProfileRequest extends FormRequest {
    public function authorize(): bool { return $this->user()!=null; }
    public function rules(): array {
        $id = $this->user()->id;
        return ['name'=>'sometimes|string|max:255','email'=>['sometimes','email',Rule::unique('users','email')->ignore($id)]];
    }
}
