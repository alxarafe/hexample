<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\CreateContact\CreateContactCommand;
use App\Application\CreateContact\CreateContactHandler;
use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

class CreateContactController
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processForm();
            return;
        }

        // Mostrar formulario vacío
        $title   = 'Nuevo Contacto';
        $contact = null;
        $error   = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);

        include __DIR__ . '/../View/contact_form.php';
    }

    private function processForm(): void
    {
        $command = new CreateContactCommand(
            name:      trim($_POST['name'] ?? ''),
            surname:   trim($_POST['surname'] ?? ''),
            notes:     trim($_POST['notes'] ?? ''),
            phones:    $this->parsePhones(),
            emails:    $this->parseEmails(),
            addresses: $this->parseAddresses(),
        );

        $handler = new CreateContactHandler($this->repository, $this->dispatcher);
        $id = $handler->handle($command);

        header("Location: index.php?action=show&id={$id}");
    }

    /**
     * @return array<array<string, string>>
     */
    private function parsePhones(): array
    {
        $phones = [];
        foreach ($_POST['phone_number'] ?? [] as $i => $number) {
            if (trim($number) !== '') {
                $phones[] = [
                    'number' => trim($number),
                    'type'   => $_POST['phone_type'][$i] ?? 'movil',
                    'label'  => trim($_POST['phone_label'][$i] ?? ''),
                ];
            }
        }
        return $phones;
    }

    /**
     * @return array<array<string, string>>
     */
    private function parseEmails(): array
    {
        $emails = [];
        foreach ($_POST['email_address'] ?? [] as $i => $email) {
            if (trim($email) !== '') {
                $emails[] = [
                    'email' => trim($email),
                    'label' => trim($_POST['email_label'][$i] ?? ''),
                ];
            }
        }
        return $emails;
    }

    /**
     * @return array<array<string, string>>
     */
    private function parseAddresses(): array
    {
        $addresses = [];
        foreach ($_POST['address_street'] ?? [] as $i => $street) {
            if (trim($street) !== '') {
                $addresses[] = [
                    'street'       => trim($street),
                    'zip'          => trim($_POST['address_zip'][$i] ?? ''),
                    'city'         => trim($_POST['address_city'][$i] ?? ''),
                    'province'     => trim($_POST['address_province'][$i] ?? ''),
                    'country_code' => trim($_POST['address_country'][$i] ?? 'ES'),
                    'type'         => $_POST['address_type'][$i] ?? 'domicilio',
                ];
            }
        }
        return $addresses;
    }
}
