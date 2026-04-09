<?php
/**
 * Vista: Página de error.
 *
 * @var string $error
 */
$title   = 'Error';
$storage = $GLOBALS['config']['storage'] ?? 'sqlite';
include __DIR__ . '/layout_header.php';
?>

<div class="card" style="text-align:center; padding:3rem;">
    <p style="font-size:2rem; margin-bottom:0.5rem;">😕</p>
    <p style="font-size:1.1rem; color:#dc2626; margin-bottom:1rem;"><?= htmlspecialchars($error) ?></p>
    <a href="index.php?action=list" class="btn btn-primary">← Volver a la lista</a>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
