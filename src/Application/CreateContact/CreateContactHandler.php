<?php

declare(strict_types=1);

namespace App\Application\CreateContact;

use App\Domain\Contact\Address;
use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactRepository;
use App\Domain\Contact\Email;
use App\Domain\Contact\Phone;
use App\Domain\Event\EventDispatcher;

/**
 * Handler para el caso de uso "Crear Contacto".
 *
 * CONCEPTO CLAVE — Caso de uso (Application Service):
 * Este handler orquesta la lógica de la aplicación:
 * 1. Recibe un Command (datos de entrada)
 * 2. Crea las entidades de dominio
 * 3. Usa el PUERTO (ContactRepository) para persistir
 * 4. Despacha los eventos de dominio acumulados
 *
 * Nota: NO sabe si el repositorio usa SQLite, JSON o cualquier otra cosa.
 * Eso es responsabilidad de la infraestructura.
 */
class CreateContactHandler
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function handle(CreateContactCommand $command): int
    {
        // 1. Crear la entidad de dominio
        //    (el agregado registra internamente un evento ContactCreated)
        $contact = new Contact(
            id:      null,
            name:    $command->name,
            surname: $command->surname,
            notes:   $command->notes,
        );

        // 2. Añadir teléfonos (el dominio valida cada uno)
        foreach ($command->phones as $phoneData) {
            if (!empty($phoneData['number'])) {
                $contact->addPhone(Phone::fromArray($phoneData));
            }
        }

        // 3. Añadir emails (el dominio valida formato)
        foreach ($command->emails as $emailData) {
            if (!empty($emailData['email'])) {
                $contact->addEmail(Email::fromArray($emailData));
            }
        }

        // 4. Añadir direcciones
        foreach ($command->addresses as $addressData) {
            if (!empty($addressData['street'])) {
                $contact->addAddress(Address::fromArray($addressData));
            }
        }

        // 5. Persistir a través del puerto (interfaz)
        $id = $this->repository->save($contact);

        // 6. Despachar eventos de dominio acumulados en el agregado.
        //    Se despachan DESPUÉS de persistir para garantizar que el
        //    hecho ya se ha materializado en la base de datos.
        $this->dispatcher->dispatch(...$contact->releaseEvents());

        return $id;
    }
}
