<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Contact;

use App\Domain\Contact\Contact;
use App\Domain\Contact\Phone;
use App\Domain\Contact\PhoneType;
use App\Domain\Contact\Email;
use App\Domain\Contact\Address;
use PHPUnit\Framework\TestCase;

class ContactTest extends TestCase
{
    public function testCrearContactoConNombreValido(): void
    {
        $contact = new Contact(null, 'María', 'García');

        $this->assertNull($contact->id);
        $this->assertSame('María', $contact->name);
        $this->assertSame('García', $contact->surname);
        $this->assertSame('María García', $contact->fullName);
    }

    public function testCrearContactoSinNombreLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('vacío');

        new Contact(null, '');
    }

    public function testAnadirTelefonoAlContacto(): void
    {
        $contact = new Contact(null, 'Carlos');
        $phone   = new Phone(null, '612345678', PhoneType::Movil, 'Personal');

        $contact->addPhone($phone);

        $this->assertCount(1, $contact->phones());
        $this->assertSame('612345678', $contact->phones()[0]->number);
    }

    public function testAnadirEmailAlContacto(): void
    {
        $contact = new Contact(null, 'Ana');
        $email   = new Email(null, 'ana@test.com', 'Personal');

        $contact->addEmail($email);

        $this->assertCount(1, $contact->emails());
        $this->assertSame('ana@test.com', $contact->emails()[0]->email);
    }

    public function testAnadirDireccionAlContacto(): void
    {
        $contact = new Contact(null, 'Pedro');
        $address = new Address(null, 'Calle Mayor, 1', '28001', 'Madrid');

        $contact->addAddress($address);

        $this->assertCount(1, $contact->addresses());
        $this->assertSame('Calle Mayor, 1', $contact->addresses()[0]->street);
    }

    public function testRenombrarContacto(): void
    {
        $contact = new Contact(1, 'Old', 'Name');
        $contact->rename('New', 'Name');

        $this->assertSame('New', $contact->name);
    }

    public function testSerializacionYDeserializacion(): void
    {
        $contact = new Contact(1, 'Test', 'User', 'Notas de prueba');
        $contact->addPhone(new Phone(null, '999', PhoneType::Fijo));
        $contact->addEmail(new Email(null, 'test@test.com'));
        $contact->addAddress(new Address(null, 'Calle Test, 1'));

        $array    = $contact->toArray();
        $restored = Contact::fromArray($array);

        $this->assertSame($contact->name, $restored->name);
        $this->assertSame($contact->surname, $restored->surname);
        $this->assertCount(1, $restored->phones());
        $this->assertCount(1, $restored->emails());
        $this->assertCount(1, $restored->addresses());
    }
}
