<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:4'],
            'roles' => ['array'],
            'roles.*' => ['integer', Rule::exists((new Role)->getTable(), 'id')],
            'permissions' => ['array'],
            'permissions.*' => ['integer', Rule::exists((new Permission)->getTable(), 'id')],
        ];
    }

    /**
     * @return array{name: string, email: string, password: string}
     */
    public function userAttributes(): array
    {
        $validated = $this->validated();

        return [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];
    }

    /**
     * @return array<int, int>
     */
    public function roleIds(): array
    {
        return array_map('intval', $this->validated('roles', []));
    }

    /**
     * @return array<int, int>
     */
    public function permissionIds(): array
    {
        return array_map('intval', $this->validated('permissions', []));
    }
}
