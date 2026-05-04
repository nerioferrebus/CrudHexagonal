<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Sistema de Usuarios') ?></title>
    <style>
        /* === RESET Y BASE === */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* === NAVEGACIÓN === */
        .navbar {
            background-color: #2c3e50;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            color: #ecf0f1;
            font-size: 1.3rem;
            font-weight: 700;
            text-decoration: none;
        }

        .navbar-links { display: flex; gap: 8px; align-items: center; }

        .navbar-links a {
            color: #bdc3c7;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 4px;
            font-size: 0.9rem;
            transition: background 0.2s, color 0.2s;
        }

        .navbar-links a:hover {
            background-color: #34495e;
            color: #fff;
        }

        .navbar-user {
            color: #1abc9c;
            font-weight: 600;
            margin-right: 10px;
            font-size: 0.9rem;
        }

        .btn-logout {
            background-color: #c0392b;
            color: #fff !important;
            border-radius: 4px;
        }

        .btn-logout:hover {
            background-color: #e74c3c !important;
        }

        /* === CONTENIDO PRINCIPAL === */
        .main-content {
            flex: 1;
            max-width: 960px;
            width: 100%;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* === ALERTAS FLASH === */
        .alert {
            padding: 14px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.95rem;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #28a745;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #dc3545;
        }

        /* === TARJETAS / FORMULARIOS === */
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 30px;
            margin-bottom: 20px;
        }

        .card h2 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 1.4rem;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
        }

        .btn {
            display: inline-block;
            padding: 10px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, transform 0.1s;
        }

        .btn:active { transform: scale(0.98); }

        .btn-primary {
            background-color: #3498db;
            color: #fff;
        }

        .btn-primary:hover { background-color: #2980b9; }

        .btn-success {
            background-color: #27ae60;
            color: #fff;
        }

        .btn-success:hover { background-color: #219a52; }

        .btn-danger {
            background-color: #e74c3c;
            color: #fff;
        }

        .btn-danger:hover { background-color: #c0392b; }

        /* === TABLAS === */
        .table-container { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background-color: #2c3e50;
            color: #fff;
        }

        th, td {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.9rem;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: background 0.15s;
        }

        tbody tr:hover { background-color: #f8f9fa; }

        /* === BADGES DE ESTADO === */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-active { background: #d4edda; color: #155724; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-inactive { background: #f8d7da; color: #721c24; }

        /* === FOOTER === */
        .footer {
            text-align: center;
            padding: 18px;
            background-color: #2c3e50;
            color: #95a5a6;
            font-size: 0.82rem;
            margin-top: auto;
        }

        /* === BIENVENIDA === */
        .welcome-box {
            text-align: center;
            padding: 50px 30px;
        }

        .welcome-box h1 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .welcome-box p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .welcome-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>

<?php require __DIR__ . '/menu.php'; ?>

<div class="main-content">
    <?php
    // Mostrar mensajes flash automáticamente
    $flashSuccess = \App\Common\Utils\SessionFlash::get('success');
    $flashError   = \App\Common\Utils\SessionFlash::get('error');

    if ($flashSuccess): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
    <?php endif; ?>
