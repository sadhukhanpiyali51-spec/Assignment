<?php
namespace App\Http\Requests\Api;
use Illuminate\Foundation\Http\FormRequest;
class PostRequest extends FormRequest {
    public function authorize(): bool { return $this->user()!=null; }
    public function rules(): array {
        return ['title'=>'required|string|max:255','content'=>'required|string','published'=>'nullable|in:1','draft'=>'nullable|in:1'];
    }
}
