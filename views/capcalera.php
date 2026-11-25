<?php
$paginaActual = $_GET['page'] ?? 'inici';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titolPagina ?? 'Biblioteca Digital') ?></title>
    <style>
        :root {
            --fons: #fafafa;
            --superficie: #ffffff;
            --vora: #e5e5e5;
            --vora-suau: #f0f0f0;
            --text: #171717;
            --text-suau: #525252;
            --text-atenuat: #737373;
            --correcte-text: #166534;
            --correcte-fons: #f0fdf4;
            --avis-text: #92400e;
            --avis-fons: #fffbeb;
            --error-text: #991b1b;
            --error-fons: #fef2f2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif;
            background-color: var(--fons);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        .contenidor-app {
            display: grid;
            grid-template-columns: 220px 1fr;
            min-height: 100vh;
        }
        aside.barra-lateral {
            background-color: var(--superficie);
            border-right: 1px solid var(--vora);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1.5rem 1rem;
        }
        .marca-lateral {
            padding: 0 0.6rem 1.25rem 0.6rem;
            border-bottom: 1px solid var(--vora-suau);
            margin-bottom: 0.75rem;
        }
        .marca-lateral h1 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.01em;
        }
        .marca-lateral .etiqueta-modul {
            display: block;
            margin-top: 0.2rem;
            font-size: 0.72rem;
            color: var(--text-atenuat);
        }
        .titol-grup-nav {
            padding: 0.85rem 0.6rem 0.35rem 0.6rem;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-atenuat);
            font-weight: 600;
        }
        .navbar, .nav-demos {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .navbar a, .nav-demos a {
            color: var(--text-suau);
            text-decoration: none;
            padding: 0.45rem 0.6rem;
            border-radius: 5px;
            font-size: 0.86rem;
            transition: background 0.12s, color 0.12s;
        }
        .navbar a:hover, .nav-demos a:hover {
            background-color: var(--fons);
            color: var(--text);
        }
        .navbar a.actiu, .nav-demos a.actiu {
            background-color: var(--text);
            color: #ffffff;
            font-weight: 500;
        }
        .peu-lateral {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--vora-suau);
        }
        .boto-reiniciar {
            display: block;
            width: 100%;
            text-align: center;
            padding: 0.45rem 0.6rem;
            color: var(--error-text);
            border: 1px solid #fecaca;
            background: var(--error-fons);
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .boto-reiniciar:hover {
            background: #fee2e2;
        }
        .espai-treball {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .barra-superior {
            padding: 1.5rem 2.5rem 0.5rem 2.5rem;
            max-width: 1200px;
            width: 100%;
        }
        .titol-superior {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        main {
            padding: 1rem 2.5rem 3rem 2.5rem;
            max-width: 1200px;
            width: 100%;
        }
        .graella-dues-columnes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            align-items: start;
        }
        @media (max-width: 960px) {
            .contenidor-app { grid-template-columns: 1fr; }
            aside.barra-lateral { height: auto; position: static; }
            .graella-dues-columnes { grid-template-columns: 1fr; }
        }
        .bloc {
            background: var(--superficie);
            border: 1px solid var(--vora);
            border-radius: 6px;
            padding: 1.25rem 1.4rem;
            margin-bottom: 1.25rem;
        }
        h2 {
            margin: 0 0 0.9rem 0;
            font-size: 0.96rem;
            font-weight: 600;
            color: var(--text);
            padding-bottom: 0.6rem;
            border-bottom: 1px solid var(--vora-suau);
        }
        h3 {
            margin: 1rem 0 0.45rem 0;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-suau);
        }
        /* Classes obligatories del PDF: stats-grid, stat-card, number */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .stat-card {
            background: var(--superficie);
            border: 1px solid var(--vora);
            border-radius: 6px;
            padding: 0.9rem 1.1rem;
        }
        .stat-card h3 {
            margin: 0 0 0.25rem 0;
            font-size: 0.75rem;
            color: var(--text-atenuat);
            font-weight: 500;
        }
        .stat-card .number {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.02em;
        }
        /* Classe obligatoria del PDF: table */
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }
        .table th {
            color: var(--text-atenuat);
            font-weight: 500;
            font-size: 0.75rem;
            padding: 0.55rem 0.7rem;
            border-bottom: 1px solid var(--vora);
            text-align: left;
        }
        .table td {
            padding: 0.65rem 0.7rem;
            border-bottom: 1px solid var(--vora-suau);
            vertical-align: middle;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .table tr.fila-vencuda {
            background-color: var(--error-fons);
        }
        .table a {
            color: var(--text);
            text-decoration: underline;
            text-underline-offset: 2px;
            font-weight: 500;
        }
        .table a:hover {
            color: var(--text-atenuat);
        }
        /* Classes obligatories del PDF: list-group, list-item */
        .list-group {
            list-style: none;
            padding: 0;
            margin: 0.5rem 0;
            border: 1px solid var(--vora);
            border-radius: 6px;
            background: var(--superficie);
        }
        .list-item {
            padding: 0.6rem 0.9rem;
            border-bottom: 1px solid var(--vora-suau);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .list-item:last-child {
            border-bottom: none;
        }
        .list-item > span:first-child {
            color: var(--text-atenuat);
            font-size: 0.83rem;
        }
        /* Etiquetes i botons en catala */
        .etiqueta {
            display: inline-block;
            padding: 0.12rem 0.5rem;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .etiqueta-correcte { background: var(--correcte-fons); color: var(--correcte-text); border-color: #bbf7d0; }
        .etiqueta-perill { background: var(--error-fons); color: var(--error-text); border-color: #fecaca; }
        .etiqueta-avis { background: var(--avis-fons); color: var(--avis-text); border-color: #fde68a; }
        .etiqueta-info { background: #f5f5f5; color: var(--text-suau); border-color: var(--vora); }
        .boto {
            display: inline-block;
            padding: 0.34rem 0.7rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.79rem;
            font-weight: 500;
            border: 1px solid var(--vora);
            background: var(--superficie);
            color: var(--text);
            cursor: pointer;
            transition: background 0.12s;
        }
        .boto:hover { background: var(--fons); text-decoration: none; }
        .boto-primari { background: var(--text); color: #ffffff; border-color: var(--text); }
        .boto-primari:hover { background: #333333; color: #ffffff; }
        .boto-correcte { background: var(--superficie); color: var(--correcte-text); border-color: #bbf7d0; }
        .boto-correcte:hover { background: var(--correcte-fons); }
        .boto-avis { background: var(--superficie); color: var(--avis-text); border-color: #fde68a; }
        .boto-avis:hover { background: var(--avis-fons); }
        .boto-perill { background: var(--superficie); color: var(--error-text); border-color: #fecaca; }
        .boto-contorn { background: var(--superficie); color: var(--text-suau); border-color: var(--vora); }
        .barra-filtres {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }
        .alerta {
            padding: 0.75rem 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border: 1px solid var(--vora);
            font-size: 0.86rem;
        }
        .alerta-perill { background: var(--error-fons); color: var(--error-text); border-color: #fecaca; }
        .alerta-correcte { background: var(--correcte-fons); color: var(--correcte-text); border-color: #bbf7d0; }
        .alerta-avis { background: var(--avis-fons); color: var(--avis-text); border-color: #fde68a; }
        .alerta-info { background: #f5f5f5; color: var(--text); border-color: var(--vora); }
        .formulari-linia {
            display: inline-flex;
            gap: 0.25rem;
            align-items: center;
        }
        select, input[type="text"] {
            padding: 0.28rem 0.45rem;
            border: 1px solid var(--vora);
            border-radius: 4px;
            font-size: 0.79rem;
            background: var(--superficie);
            color: var(--text);
        }
        code {
            font-family: "Consolas", monospace;
            font-size: 0.8rem;
            background: #f5f5f5;
            color: var(--text);
            padding: 0.1rem 0.32rem;
            border-radius: 3px;
        }
        pre.caixa-codi {
            background: #f5f5f5;
            color: var(--text);
            border: 1px solid var(--vora);
            padding: 0.9rem 1rem;
            border-radius: 5px;
            overflow-x: auto;
            font-family: "Consolas", monospace;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
<div class="contenidor-app">
    <aside class="barra-lateral">
        <div class="marca-lateral">
            <h1><?= htmlspecialchars(isset($biblioteca) ? $biblioteca->getNom() : 'Biblioteca Digital') ?></h1>
            <span class="etiqueta-modul">M0613-B2 &middot; PHP 8 POO</span>
        </div>

        <div class="titol-grup-nav">Navegació</div>
        <nav class="navbar">
            <a href="index.php" class="<?= $paginaActual === 'inici' ? 'actiu' : '' ?>">Inici</a>
            <a href="index.php?page=materials" class="<?= in_array($paginaActual, ['materials', 'material'], true) ? 'actiu' : '' ?>">Materials</a>
            <a href="index.php?page=usuaris" class="<?= in_array($paginaActual, ['usuaris', 'usuari'], true) ? 'actiu' : '' ?>">Usuaris</a>
            <a href="index.php?page=prestecs" class="<?= in_array($paginaActual, ['prestecs', 'prestec', 'retorn'], true) ? 'actiu' : '' ?>">Préstecs</a>
            <a href="index.php?page=reserves" class="<?= in_array($paginaActual, ['reserves', 'reserva'], true) ? 'actiu' : '' ?>">Reserves</a>
            <a href="index.php?page=estadistiques" class="<?= $paginaActual === 'estadistiques' ? 'actiu' : '' ?>">Estadístiques</a>
            <a href="index.php?page=auditoria" class="<?= $paginaActual === 'auditoria' ? 'actiu' : '' ?>">Auditoria</a>
        </nav>

        <div class="titol-grup-nav">Demostracions</div>
        <div class="nav-demos">
            <a href="index.php?page=demo_magic" class="<?= $paginaActual === 'demo_magic' ? 'actiu' : '' ?>">Mètodes Màgics</a>
            <a href="index.php?page=demo_serialization" class="<?= $paginaActual === 'demo_serialization' ? 'actiu' : '' ?>">Serialització</a>
            <a href="index.php?page=demo_exceptions" class="<?= $paginaActual === 'demo_exceptions' ? 'actiu' : '' ?>">Excepcions</a>
            <a href="index.php?page=demo_autoload" class="<?= $paginaActual === 'demo_autoload' ? 'actiu' : '' ?>">Autoload PSR-4</a>
        </div>

        <div class="peu-lateral">
            <a href="index.php?page=reset" class="boto-reiniciar">Reiniciar sessió</a>
        </div>
    </aside>

    <div class="espai-treball">
        <div class="barra-superior">
            <h2 class="titol-superior" style="border:none; padding:0; margin:0;"><?= htmlspecialchars($titolPagina ?? 'Panell') ?></h2>
        </div>
        <main>
