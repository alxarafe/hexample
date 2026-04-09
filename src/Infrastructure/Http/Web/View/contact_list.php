<?php
/**
 * Vista: Lista de contactos.
 *
 * @var string $title
 * @var string $storage
 * @var \App\Domain\Contact\Contact[] $contacts
 */
include __DIR__ . '/layout_header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
    <h2 style="font-size:1.3rem; color:#1e293b;">📋 Contactos (<?= count($contacts) ?>)</h2>
    <a href="index.php?action=create" class="btn btn-primary">➕ Nuevo contacto</a>
</div>

<?php if (empty($contacts)): ?>
    <div class="card" style="text-align:center; padding:3rem; color:#94a3b8;">
        <p style="font-size:1.2rem; margin-bottom:0.5rem;">📭 No hay contactos todavía</p>
        <p>Pulsa "Nuevo contacto" para añadir el primero.</p>
    </div>
<?php else: ?>
    <div class="card" style="padding:0; overflow:hidden;">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfonos</th>
                    <th>Emails</th>
                    <th>Direcciones</th>
                    <th style="width:140px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td>
                        <a href="index.php?action=show&id=<?= $contact->id ?>"
                           style="color:#1e40af; text-decoration:none; font-weight:500;">
                            <?= htmlspecialchars($contact->fullName) ?>
                        </a>
                    </td>
                    <td style="font-size:0.85rem; color:#64748b;">
                        <?= count($contact->phones()) ?> tel.
                    </td>
                    <td style="font-size:0.85rem; color:#64748b;">
                        <?= count($contact->emails()) ?> email
                    </td>
                    <td style="font-size:0.85rem; color:#64748b;">
                        <?= count($contact->addresses()) ?> dir.
                    </td>
                    <td>
                        <a href="index.php?action=edit&id=<?= $contact->id ?>" class="btn btn-secondary btn-sm">✏️</a>
                        <a href="index.php?action=delete&id=<?= $contact->id ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar este contacto?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
