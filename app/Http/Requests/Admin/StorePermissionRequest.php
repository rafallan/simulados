<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StorePermissionRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', Rule::unique((new Permission)->getTable(), 'name')->where('guard_name', 'web')],
            'roles' => ['array'],
            'roles.*' => ['integer', Rule::exists((new Role)->getTable(), 'id')],
        ];
    }

    /**
     * @return array{name: string, guard_name: string}
     */
    public function permissionAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
            'guard_name' => 'web',
        ];
    }

    /**
     * @return array<int, int>
     */
    public function roleIds(): array
    {
        return array_map('intval', $this->validated('roles', []));
    }
}
