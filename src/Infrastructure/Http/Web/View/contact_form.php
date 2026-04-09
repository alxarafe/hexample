<?php
/**
 * Vista: Formulario de crear/editar contacto.
 *
 * @var string $title
 * @var \App\Domain\Contact\Contact|null $contact  (null si es creación)
 * @var string|null $error  Mensaje de error de validación
 */
$storage  = $GLOBALS['config']['storage'] ?? 'sqlite';
$isEdit   = $contact !== null;
$formAction = $isEdit
    ? "index.php?action=edit&id={$contact->id}"
    : 'index.php?action=create';
include __DIR__ . '/layout_header.php';
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
    <h2 style="font-size:1.3rem; color:#1e293b;">
        <?= $isEdit ? '✏️' : '➕' ?> <?= htmlspecialchars($title) ?>
    </h2>
    <a href="index.php?action=list" class="btn btn-secondary">← Volver</a>
</div>

<form method="POST" action="<?= $formAction ?>" class="card">
    <!-- Datos básicos -->
    <div class="form-row">
        <div class="form-group">
            <label for="name">Nombre *</label>
            <input type="text" id="name" name="name" required
                   value="<?= htmlspecialchars($contact?->name ?? '') ?>"
                   placeholder="Ej: María">
        </div>
        <div class="form-group">
            <label for="surname">Apellidos</label>
            <input type="text" id="surname" name="surname"
                   value="<?= htmlspecialchars($contact?->surname ?? '') ?>"
                   placeholder="Ej: García López">
        </div>
    </div>
    <div class="form-group">
        <label for="notes">Observaciones</label>
        <textarea id="notes" name="notes" rows="2"
                  placeholder="Notas sobre este contacto..."><?= htmlspecialchars($contact?->notes ?? '') ?></textarea>
    </div>

    <!-- ── Teléfonos ──────────────────────────────────── -->
    <div class="section-title">📞 Teléfonos</div>
    <div id="phones-container">
        <?php
        $phones = $isEdit ? $contact->phones() : [];
        if (empty($phones)) $phones = [null]; // al menos una fila vacía
        foreach ($phones as $i => $phone):
        ?>
        <div class="dynamic-item">
            <div class="form-row" style="align-items:end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Número</label>
                    <input type="text" name="phone_number[]"
                           value="<?= htmlspecialchars($phone?->number ?? '') ?>"
                           placeholder="612345678">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Tipo</label>
                    <select name="phone_type[]">
                        <?php foreach (['movil'=>'Móvil','fijo'=>'Fijo','trabajo'=>'Trabajo','fax'=>'Fax'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($phone?->type->value ?? 'movil') === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Etiqueta</label>
                    <input type="text" name="phone_label[]"
                           value="<?= htmlspecialchars($phone?->label ?? '') ?>"
                           placeholder="Personal, Oficina...">
                </div>
                <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-add btn-sm" onclick="addPhone()">+ Añadir teléfono</button>

    <!-- ── Emails ─────────────────────────────────────── -->
    <div class="section-title">📧 Emails</div>
    <div id="emails-container">
        <?php
        $emails = $isEdit ? $contact->emails() : [];
        if (empty($emails)) $emails = [null];
        foreach ($emails as $i => $email):
        ?>
        <div class="dynamic-item">
            <div class="form-row" style="align-items:end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Email</label>
                    <input type="email" name="email_address[]"
                           value="<?= htmlspecialchars($email?->email ?? '') ?>"
                           placeholder="usuario@ejemplo.com">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Etiqueta</label>
                    <input type="text" name="email_label[]"
                           value="<?= htmlspecialchars($email?->label ?? '') ?>"
                           placeholder="Personal, Trabajo...">
                </div>
                <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-add btn-sm" onclick="addEmail()">+ Añadir email</button>

    <!-- ── Direcciones ────────────────────────────────── -->
    <div class="section-title">🏠 Direcciones</div>
    <div id="addresses-container">
        <?php
        $addresses = $isEdit ? $contact->addresses() : [];
        if (empty($addresses)) $addresses = [null];
        foreach ($addresses as $i => $address):
        ?>
        <div class="dynamic-item">
            <div class="form-row" style="align-items:end;">
                <div class="form-group" style="margin-bottom:0; grid-column: span 2;">
                    <label>Calle</label>
                    <input type="text" name="address_street[]"
                           value="<?= htmlspecialchars($address?->street ?? '') ?>"
                           placeholder="Calle Mayor, 15 3ºA">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Tipo</label>
                    <select name="address_type[]">
                        <?php foreach (['domicilio'=>'Domicilio','trabajo'=>'Trabajo','envio'=>'Envío'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($address?->type ?? 'domicilio') === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
            </div>
            <div class="form-row" style="margin-top:0.5rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="address_zip[]"
                           value="<?= htmlspecialchars($address?->zip ?? '') ?>"
                           placeholder="C.P.">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="address_city[]"
                           value="<?= htmlspecialchars($address?->city ?? '') ?>"
                           placeholder="Localidad">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="address_province[]"
                           value="<?= htmlspecialchars($address?->province ?? '') ?>"
                           placeholder="Provincia">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="address_country[]" maxlength="2"
                           value="<?= htmlspecialchars($address?->countryCode ?? 'ES') ?>"
                           placeholder="ES">
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-add btn-sm" onclick="addAddress()">+ Añadir dirección</button>

    <!-- Botón de envío -->
    <div style="margin-top:1.5rem; padding-top:1rem; border-top:1px solid #e2e8f0; text-align:right;">
        <a href="index.php?action=list" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? '💾 Guardar cambios' : '➕ Crear contacto' ?>
        </button>
    </div>
</form>

<script>
/**
 * JavaScript mínimo para añadir filas dinámicas al formulario.
 * Se usa JS vanilla — sin frameworks — para mantener la simplicidad didáctica.
 */
function addPhone() {
    const html = `<div class="dynamic-item">
        <div class="form-row" style="align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Número</label>
                <input type="text" name="phone_number[]" placeholder="612345678">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Tipo</label>
                <select name="phone_type[]">
                    <option value="movil">Móvil</option>
                    <option value="fijo">Fijo</option>
                    <option value="trabajo">Trabajo</option>
                    <option value="fax">Fax</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Etiqueta</label>
                <input type="text" name="phone_label[]" placeholder="Personal, Oficina...">
            </div>
            <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
        </div>
    </div>`;
    document.getElementById('phones-container').insertAdjacentHTML('beforeend', html);
}

function addEmail() {
    const html = `<div class="dynamic-item">
        <div class="form-row" style="align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Email</label>
                <input type="email" name="email_address[]" placeholder="usuario@ejemplo.com">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Etiqueta</label>
                <input type="text" name="email_label[]" placeholder="Personal, Trabajo...">
            </div>
            <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
        </div>
    </div>`;
    document.getElementById('emails-container').insertAdjacentHTML('beforeend', html);
}

function addAddress() {
    const html = `<div class="dynamic-item">
        <div class="form-row" style="align-items:end;">
            <div class="form-group" style="margin-bottom:0; grid-column: span 2;">
                <label>Calle</label>
                <input type="text" name="address_street[]" placeholder="Calle Mayor, 15 3ºA">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Tipo</label>
                <select name="address_type[]">
                    <option value="domicilio">Domicilio</option>
                    <option value="trabajo">Trabajo</option>
                    <option value="envio">Envío</option>
                </select>
            </div>
            <button type="button" class="btn-remove" onclick="this.closest('.dynamic-item').remove()">✕</button>
        </div>
        <div class="form-row" style="margin-top:0.5rem;">
            <div class="form-group" style="margin-bottom:0;">
                <input type="text" name="address_zip[]" placeholder="C.P.">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <input type="text" name="address_city[]" placeholder="Localidad">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <input type="text" name="address_province[]" placeholder="Provincia">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <input type="text" name="address_country[]" maxlength="2" value="ES" placeholder="ES">
            </div>
        </div>
    </div>`;
    document.getElementById('addresses-container').insertAdjacentHTML('beforeend', html);
}
</script>

<?php include __DIR__ . '/layout_footer.php'; ?>
