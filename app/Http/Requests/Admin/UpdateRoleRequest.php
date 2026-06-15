<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UpdateRoleRequest extends FormRequest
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
        $role = $this->route('role');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique((new Role)->getTable(), 'name')->where('guard_name', 'web')->ignore($role)],
            'permissions' => ['array'],
            'permissions.*' => ['integer', Rule::exists((new Permission)->getTable(), 'id')],
        ];
    }

    /**
     * @return array{name: string}
     */
    public function roleAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
        ];
    }

    /**
     * @return array<int, int>
     */
    public function permissionIds(): array
    {
        return array_map('intval', $this->validated('permissions', []));
    }
}
