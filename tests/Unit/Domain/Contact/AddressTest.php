<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Contact;

use App\Domain\Contact\Address;
use PHPUnit\Framework\TestCase;

class AddressTest extends TestCase
{
    public function testCrearDireccionValida(): void
    {
        $address = new Address(
            id: null,
            street: 'Calle Mayor, 15',
            zip: '28001',
            city: 'Madrid',
            province: 'Madrid',
            countryCode: 'ES',
            type: 'domicilio',
        );

        $this->assertSame('Calle Mayor, 15', $address->street);
        $this->assertSame('28001', $address->zip);
        $this->assertSame('Madrid', $address->city);
        $this->assertSame('ES', $address->countryCode);
    }

    public function testCalleVaciaLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('vacía');

        new Address(null, '');
    }

    public function testDireccionFormateada(): void
    {
        $address = new Address(null, 'Calle Test', '12345', 'Ciudad', 'Provincia', 'ES');

        $this->assertSame('Calle Test, 12345, Ciudad, Provincia, ES', $address->formatted());
    }

    public function testSerializacion(): void
    {
        $address  = new Address(null, 'Test St', '00000', 'City');
        $array    = $address->toArray();
        $restored = Address::fromArray($array);

        $this->assertSame($address->street, $restored->street);
        $this->assertSame($address->zip, $restored->zip);
    }
}
