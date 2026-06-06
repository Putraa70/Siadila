<?php

namespace App\Modules\UserManagement\DTOs;

final readonly class UserData
{
    public function __construct(
        public ?int $unitId,
        public string $name,
        public string $email,
        public string $status,
        public string $role,
        public ?string $password = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            unitId: $payload['unit_id'] ?? null,
            name: $payload['name'],
            email: $payload['email'],
            status: $payload['status'] ?? 'active',
            role: $payload['role'] ?? ($payload['roles'][0] ?? ''),
            password: $payload['password'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function attributes(): array
    {
        $attributes = [
            'unit_id' => $this->unitId,
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status,
        ];

        if ($this->password !== null) {
            $attributes['password'] = $this->password;
        }

        return $attributes;
    }
}
