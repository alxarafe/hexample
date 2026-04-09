<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Contact;

use App\Domain\Contact\Phone;
use App\Domain\Contact\PhoneType;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public function testCrearTelefonoValido(): void
    {
        $phone = new Phone(null, '612345678', PhoneType::Movil, 'Personal');

        $this->assertSame('612345678', $phone->number);
        $this->assertSame(PhoneType::Movil, $phone->type);
        $this->assertSame('Personal', $phone->label);
    }

    public function testTelefonoVacioLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Phone(null, '');
    }

    public function testDostelefonosIgualesPorValor(): void
    {
        $a = new Phone(1, '999', PhoneType::Fijo);
        $b = new Phone(2, '999', PhoneType::Fijo);

        $this->assertTrue($a->equals($b));
    }

    public function testDostelefonosDistintos(): void
    {
        $a = new Phone(null, '999', PhoneType::Fijo);
        $b = new Phone(null, '888', PhoneType::Fijo);

        $this->assertFalse($a->equals($b));
    }

    public function testSerializacion(): void
    {
        $phone = new Phone(5, '612', PhoneType::Trabajo, 'Oficina');
        $array = $phone->toArray();

        $this->assertSame(5, $array['id']);
        $this->assertSame('612', $array['number']);
        $this->assertSame('trabajo', $array['type']);

        $restored = Phone::fromArray($array);
        $this->assertTrue($phone->equals($restored));
    }
}
