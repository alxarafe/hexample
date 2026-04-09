<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Contact;

use App\Domain\Contact\Email;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testCrearEmailValido(): void
    {
        $email = new Email(null, 'test@example.com', 'Personal');

        $this->assertSame('test@example.com', $email->email);
        $this->assertSame('Personal', $email->label);
    }

    public function testEmailInvalidoLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('formato válido');

        new Email(null, 'no-es-un-email');
    }

    public function testEmailVacioLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Email(null, '');
    }

    public function testDosEmailsIgualesSonEquivalentes(): void
    {
        $a = new Email(1, 'TEST@Example.COM');
        $b = new Email(2, 'test@example.com');

        $this->assertTrue($a->equals($b));
    }
}
