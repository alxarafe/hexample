<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\GetContact\GetContactHandler;
use App\Application\GetContact\GetContactQuery;
use App\Application\UpdateContact\UpdateContactCommand;
use App\Application\UpdateContact\UpdateContactHandler;
use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

class UpdateContactController
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function handle(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processForm($id);
            return;
        }

        // Cargar el contacto para rellenar el formulario
        $handler = new GetContactHandler($this->repository);
        $contact = $handler->handle(new GetContactQuery($id));

        $title = 'Editar: ' . $contact->fullName;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);

        include __DIR__ . '/../View/contact_form.php';
    }

    private function processForm(int $id): void
    {
        $command = new UpdateContactCommand(
            id:        $id,
            name:      trim($_POST['name'] ?? ''),
            surname:   trim($_POST['surname'] ?? ''),
            notes:     trim($_POST['notes'] ?? ''),
            phones:    $this->parsePhones(),
            emails:    $this->parseEmails(),
            addresses: $this->parseAddresses(),
        );

        $handler = new UpdateContactHandler($this->repository, $this->dispatcher);
        $handler->handle($command);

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
