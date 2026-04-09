<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Hexample') ?> — Hexample</title>
    <meta name="description" content="Aplicación didáctica de arquitectura hexagonal en PHP">
    <style>
        /* ── Reset y tipografía ──────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #1e293b;
            background: #f8fafc;
            min-height: 100vh;
        }

        /* ── Header ──────────────────────────────────────── */
        header {
            background: linear-gradient(135deg, #1e40af 0%, #7c3aed 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        header h1 { font-size: 1.3rem; font-weight: 600; }
        header h1 span { opacity: 0.7; font-weight: 400; font-size: 0.85em; }
        header nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            margin-left: 1.5rem;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        header nav a:hover { color: white; }

        /* ── Badge de infraestructura ────────────────────── */
        .badge {
            display: inline-block;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-sqlite { background: #dbeafe; color: #1e40af; }
        .badge-json   { background: #fef3c7; color: #92400e; }

        /* ── Contenido principal ──────────────────────────── */
        main {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* ── Tarjetas ────────────────────────────────────── */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }

        /* ── Tablas ──────────────────────────────────────── */
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 2px solid #e2e8f0;
            color: #64748b;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        tr:hover td { background: #f8fafc; }

        /* ── Botones ─────────────────────────────────────── */
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary {
            background: #3b82f6;
            color: white;
        }
        .btn-primary:hover { background: #2563eb; }
        .btn-secondary {
            background: #e2e8f0;
            color: #475569;
        }
        .btn-secondary:hover { background: #cbd5e1; }
        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.8rem; }

        /* ── Formularios ─────────────────────────────────── */
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
            font-size: 0.85rem;
            color: #475569;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
        }

        /* ── Secciones dinámicas ─────────────────────────── */
        .section-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #334155;
            margin: 1.5rem 0 0.5rem;
            padding-bottom: 0.3rem;
            border-bottom: 2px solid #e2e8f0;
        }
        .dynamic-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
        }
        .btn-add {
            background: #ecfdf5;
            color: #059669;
            border: 1px dashed #a7f3d0;
        }
        .btn-add:hover { background: #d1fae5; }
        .btn-remove {
            background: none;
            color: #ef4444;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
        }

        /* ── Alertas ─────────────────────────────────────── */
        .alert { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* ── Detalles del contacto ────────────────────────── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        .detail-section h3 {
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        .detail-section ul { list-style: none; }
        .detail-section li {
            padding: 0.4rem 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        .detail-section li:last-child { border-bottom: none; }
        .type-tag {
            display: inline-block;
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            font-size: 0.7rem;
            background: #e2e8f0;
            color: #475569;
            margin-left: 0.3rem;
        }

        /* ── Footer ──────────────────────────────────────── */
        footer {
            text-align: center;
            padding: 2rem;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        /* ── Responsive ──────────────────────────────────── */
        @media (max-width: 640px) {
            .detail-grid { grid-template-columns: 1fr; }
            header { flex-direction: column; gap: 0.5rem; }
        }
    </style>
</head>
<body>
    <header>
        <h1>📒 Hexample <span>— Arquitectura Hexagonal</span></h1>
        <div>
            <span class="badge badge-<?= htmlspecialchars($storage ?? 'sqlite') ?>">
                <?= strtoupper($storage ?? 'sqlite') ?>
            </span>
            <nav style="display:inline">
                <a href="index.php?action=list">📋 Contactos</a>
                <a href="index.php?action=create">➕ Nuevo</a>
                <a href="api.php?action=list" target="_blank">🔌 API</a>
            </nav>
        </div>
    </header>

    <main>
        <?php /* El contenido de cada vista se insertará aquí */ ?>
