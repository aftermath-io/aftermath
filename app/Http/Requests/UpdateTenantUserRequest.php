<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTenantUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tenant = $this->route('tenant');
        $userId = (int) $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail) use ($tenant, $userId): void {
                    $exists = $tenant->run(
                        fn (): bool => User::query()->where('email', $value)->whereKeyNot($userId)->exists(),
                    );

                    if ($exists) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
        ];
    }
}
