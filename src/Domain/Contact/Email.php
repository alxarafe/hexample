<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * Value Object que representa una dirección de correo electrónico.
 *
 * CONCEPTO CLAVE — Validación en el dominio:
 * La validación del formato del email ocurre AQUÍ, en el dominio,
 * NO en el controlador ni en la base de datos. Esto garantiza que
 * NUNCA existirá un Email con formato inválido, sin importar
 * qué adaptador de entrada se utilice (web, API, CLI...).
 */
class Email
{
    public function __construct(
        public readonly ?int   $id,
        public private(set) string $email,
        public private(set) string $label = '',
    ) {
        $this->assertValidEmail($email);
    }

    public function equals(self $other): bool
    {
        return strtolower($this->email) === strtolower($other->email);
    }

    public function __toString(): string
    {
        $suffix = $this->label !== '' ? " ({$this->label})" : '';

        return "{$this->email}{$suffix}";
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id'    => $this->id,
            'email' => $this->email,
            'label' => $this->label,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id:    $data['id'] ?? null,
            email: $data['email'],
            label: $data['label'] ?? '',
        );
    }

    // ── Validaciones de dominio ──────────────────────────────

    private function assertValidEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException(
                "El correo electrónico '{$email}' no tiene un formato válido."
            );
        }
    }
}
