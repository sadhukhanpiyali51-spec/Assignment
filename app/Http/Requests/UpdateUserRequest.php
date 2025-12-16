<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only admins should be able to update users.
     */
    public function authorize(): bool
    {
        // Allow admin to update; allow users to update themselves as backup
        $user = $this->user();
        $target = $this->route('user'); // route('user') model bound
        if (! $user) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        // allow owner updating their own profile
        return $target && $user->id === $target->id;
    }


    /**
     * Validation rules for updating a user.
     */
    public function rules(): array
    {
        // user being updated (route model binding)
        $userId = $this->route('user') ? $this->route('user')->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required','email','max:255',
                Rule::unique('users','email')->ignore($userId),
            ],
            'roles' => ['nullable','array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }

    /**
     * Prepare data for validation (optional).
     */
    protected function prepareForValidation(): void
    {
        // ensure roles is an array if missing
        if ($this->has('roles') && !is_array($this->roles)) {
            $this->merge(['roles' => explode(',', $this->roles)]);
        }
    }
}
