<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * Value Object que representa una dirección postal.
 *
 * Inspirado en la tabla `addresses` de Alxarafe, simplificado
 * para fines didácticos. Incluye los campos esenciales:
 * calle, código postal, localidad, provincia y país.
 */
class Address
{
    public function __construct(
        public readonly ?int $id,
        public private(set) string $street,
        public private(set) string $zip = '',
        public private(set) string $city = '',
        public private(set) string $province = '',
        public private(set) string $countryCode = 'ES',
        public private(set) string $type = 'domicilio',
    ) {
        $this->assertNotEmpty($street);
    }

    /**
     * Devuelve la dirección formateada en una sola línea.
     */
    public function formatted(): string
    {
        $parts = array_filter([
            $this->street,
            $this->zip,
            $this->city,
            $this->province,
            $this->countryCode,
        ], fn(string $p) => $p !== '');

        return implode(', ', $parts);
    }

    public function __toString(): string
    {
        return $this->formatted();
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'street' => $this->street,
            'zip' => $this->zip,
            'city' => $this->city,
            'province' => $this->province,
            'country_code' => $this->countryCode,
            'type' => $this->type,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            street: $data['street'],
            zip: $data['zip'] ?? '',
            city: $data['city'] ?? '',
            province: $data['province'] ?? '',
            countryCode: $data['country_code'] ?? 'ES',
            type: $data['type'] ?? 'domicilio',
        );
    }

    private function assertNotEmpty(string $street): void
    {
        if (trim($street) === '') {
            throw new \InvalidArgumentException(
                'La calle de la dirección no puede estar vacía.'
            );
        }
    }
}
