<?php
/**
 * Vista: Detalle de un contacto.
 *
 * @var string $title
 * @var \App\Domain\Contact\Contact $contact
 */
$storage = $GLOBALS['config']['storage'] ?? 'sqlite';
include __DIR__ . '/layout_header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
    <h2 style="font-size:1.3rem; color:#1e293b;">👤 <?= htmlspecialchars($contact->fullName) ?></h2>
    <div>
        <a href="index.php?action=edit&id=<?= $contact->id ?>" class="btn btn-primary">✏️ Editar</a>
        <a href="index.php?action=list" class="btn btn-secondary">← Volver</a>
    </div>
</div>

<div class="card">
    <?php if ($contact->notes !== ''): ?>
        <p style="color:#64748b; font-style:italic; margin-bottom:1rem;">
            📝 <?= htmlspecialchars($contact->notes) ?>
        </p>
    <?php endif; ?>

    <div class="detail-grid">
        <!-- Teléfonos -->
        <div class="detail-section">
            <h3>📞 Teléfonos</h3>
            <?php if (empty($contact->phones())): ?>
                <p style="color:#94a3b8; font-size:0.85rem;">Sin teléfonos</p>
            <?php else: ?>
                <ul>
                <?php foreach ($contact->phones() as $phone): ?>
                    <li>
                        <?= htmlspecialchars($phone->number) ?>
                        <span class="type-tag"><?= $phone->type->value ?></span>
                        <?php if ($phone->label !== ''): ?>
                            <span style="color:#94a3b8; font-size:0.8rem;">— <?= htmlspecialchars($phone->label) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Emails -->
        <div class="detail-section">
            <h3>📧 Emails</h3>
            <?php if (empty($contact->emails())): ?>
                <p style="color:#94a3b8; font-size:0.85rem;">Sin emails</p>
            <?php else: ?>
                <ul>
                <?php foreach ($contact->emails() as $email): ?>
                    <li>
                        <a href="mailto:<?= htmlspecialchars($email->email) ?>" style="color:#1e40af;">
                            <?= htmlspecialchars($email->email) ?>
                        </a>
                        <?php if ($email->label !== ''): ?>
                            <span style="color:#94a3b8; font-size:0.8rem;">— <?= htmlspecialchars($email->label) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Direcciones -->
        <div class="detail-section" style="grid-column: span 2;">
            <h3>🏠 Direcciones</h3>
            <?php if (empty($contact->addresses())): ?>
                <p style="color:#94a3b8; font-size:0.85rem;">Sin direcciones</p>
            <?php else: ?>
                <ul>
                <?php foreach ($contact->addresses() as $address): ?>
                    <li>
                        <?= htmlspecialchars($address->formatted()) ?>
                        <span class="type-tag"><?= htmlspecialchars($address->type) ?></span>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div style="margin-top:1.5rem; padding-top:1rem; border-top:1px solid #e2e8f0; color:#94a3b8; font-size:0.75rem;">
        Creado: <?= $contact->createdAt ?> · Actualizado: <?= $contact->updatedAt ?>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
