<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User && ($this->user()?->can('update', $targetUser) ?? false);
    }

    /**
     * Normalize email casing and checkbox boolean input before validation.
     */
    protected function prepareForValidation(): void
    {
        $merged = [
            'is_active' => $this->boolean('is_active'),
        ];

        if (is_string($this->input('email'))) {
            $merged['email'] = Str::lower(trim($this->input('email')));
        }

        $this->merge($merged);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User $targetUser */
        $targetUser = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($targetUser->id),
            ],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * Enforce Super Admin self-protection and last-active-Super-Admin invariants (FR-07).
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var User $actor */
                $actor = $this->user();

                /** @var User $targetUser */
                $targetUser = $this->route('user');

                $newRole = UserRole::tryFrom((string) $this->input('role'));
                $isActive = $this->boolean('is_active');

                if ($actor->id === $targetUser->id) {
                    if (! $isActive) {
                        $validator->errors()->add('is_active', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
                    }

                    if ($newRole !== UserRole::SuperAdmin) {
                        $validator->errors()->add('role', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
                    }

                    return;
                }

                $wasActiveSuperAdmin = $targetUser->isSuperAdmin() && $targetUser->is_active;
                $remainsActiveSuperAdmin = $newRole === UserRole::SuperAdmin && $isActive;

                if ($wasActiveSuperAdmin && ! $remainsActiveSuperAdmin) {
                    $hasOtherActiveSuperAdmin = User::query()
                        ->where('role', UserRole::SuperAdmin)
                        ->where('is_active', true)
                        ->whereKeyNot($targetUser->id)
                        ->exists();

                    if (! $hasOtherActiveSuperAdmin) {
                        $validator->errors()->add('role', 'Sistem wajib memiliki minimal satu Super Admin aktif.');
                    }
                }
            },
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
        ];
    }
}
