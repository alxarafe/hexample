<?php

declare(strict_types=1);

namespace App\Application\UpdateContact;

use App\Domain\Contact\Address;
use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactRepository;
use App\Domain\Contact\Email;
use App\Domain\Contact\Phone;

class UpdateContactHandler
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(UpdateContactCommand $command): void
    {
        // 1. Recuperar el contacto existente (lanza excepción si no existe)
        $contact = $this->repository->findById($command->id);

        // 2. Actualizar datos básicos
        $contact->rename($command->name, $command->surname);
        $contact->updateNotes($command->notes);

        // 3. Reemplazar colecciones hijas completamente
        //    (estrategia "delete & recreate" — sencilla para enseñar)
        $phones = [];
        foreach ($command->phones as $phoneData) {
            if (!empty($phoneData['number'])) {
                $phones[] = Phone::fromArray($phoneData);
            }
        }
        $contact->setPhones($phones);

        $emails = [];
        foreach ($command->emails as $emailData) {
            if (!empty($emailData['email'])) {
                $emails[] = Email::fromArray($emailData);
            }
        }
        $contact->setEmails($emails);

        $addresses = [];
        foreach ($command->addresses as $addressData) {
            if (!empty($addressData['street'])) {
                $addresses[] = Address::fromArray($addressData);
            }
        }
        $contact->setAddresses($addresses);

        // 4. Persistir los cambios
        $this->repository->save($contact);
    }
}
