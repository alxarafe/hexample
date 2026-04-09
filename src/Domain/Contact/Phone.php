<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * Value Object que representa un número de teléfono.
 *
 * CONCEPTO CLAVE — Value Object:
 * Un Value Object se define por su VALOR, no por su identidad.
 * Dos teléfonos con el mismo número y tipo son considerados iguales.
 * Son inmutables: una vez creados, no se modifican.
 *
 * En la base de datos tendrá un ID (necesidad técnica), pero en el
 * dominio lo que importa es el número y el tipo, no el ID.
 */
class Phone
{
    public function __construct(
        public readonly ?int      $id,
        public private(set) string    $number,
        public private(set) PhoneType $type  = PhoneType::Movil,
        public private(set) string    $label = '',
    ) {
        $this->assertNotEmpty($number);
    }

    /**
     * Compara dos teléfonos por valor (no por identidad/ID).
     */
    public function equals(self $other): bool
    {
        return $this->number === $other->number
            && $this->type === $other->type;
    }

    /**
     * Representación legible del teléfono.
     */
    public function __toString(): string
    {
        $suffix = $this->label !== '' ? " ({$this->label})" : '';

        return "{$this->number} [{$this->type->value}]{$suffix}";
    }

    /**
     * Convierte a array para serialización (usado por JSON).
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id'     => $this->id,
            'number' => $this->number,
            'type'   => $this->type->value,
            'label'  => $this->label,
        ];
    }

    /**
     * Crea una instancia desde un array (usado por JSON).
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id:     $data['id'] ?? null,
            number: $data['number'],
            type:   PhoneType::from($data['type'] ?? 'movil'),
            label:  $data['label'] ?? '',
        );
    }

    // ── Validaciones de dominio ──────────────────────────────

    private function assertNotEmpty(string $number): void
    {
        if (trim($number) === '') {
            throw new \InvalidArgumentException(
                'El número de teléfono no puede estar vacío.'
            );
        }
    }
}
