<?php

require_once __DIR__ . '/controllers/StudentController.php';
require_once __DIR__ . '/controllers/MajorController.php';

$page = $_GET['page'] ?? 'student';
$action = $_GET['action'] ?? 'index';

// จัดการบันทึกและลบข้อมูลก่อนแสดง HTML เพื่อให้ header() ใช้งานได้
if ($page === 'student' && in_array($action, ['store', 'delete'], true)) {
    $controller = new StudentController();

    if ($action === 'store') {
        $controller->store();
    } else {
        $controller->delete();
    }

    // ป้องกันการแสดงหน้าเว็บต่อ หาก Controller ไม่ได้ exit
    exit;
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>

    <style>
        :root {
            color-scheme: dark;
            --ink: #e8f3ff;
            --muted: #8da6c3;
            --accent: #36d8f2;
            --line: #203b59;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: clamp(24px, 5vw, 58px) 20px;
            color: var(--ink);
            font-family: "Segoe UI", Tahoma, sans-serif;
            background:
                radial-gradient(ellipse at 12% 0%, #0c3b5a 0, transparent 35%),
                radial-gradient(ellipse at 90% 15%, #102c55 0, transparent 32%),
                linear-gradient(145deg, #06101e, #08172a 55%, #091b2f);
        }

        body::before {
            position: fixed;
            z-index: 0;
            inset: 0;
            background-image:
                linear-gradient(#36d8f20a 1px, transparent 1px),
                linear-gradient(90deg, #36d8f20a 1px, transparent 1px);
            background-size: 46px 46px;
            content: "";
            pointer-events: none;
            mask-image: radial-gradient(ellipse at center, #000 15%, transparent 85%);
        }

        .container {
            position: relative;
            z-index: 1;
            width: min(100%, 1080px);
            margin: 0 auto;
        }

        .site-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 30px;
        }

        .brand-mark {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            border: 1px solid #45dff566;
            border-radius: 14px;
            color: #d7fbff;
            background: linear-gradient(145deg, #1ca9ca, #1766bc);
            box-shadow: 0 0 28px #16cce433, inset 0 1px #ffffff36;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .brand-mark svg {
            width: 26px;
            height: 26px;
        }

        .brand-copy h1 {
            margin: 0;
            font-size: clamp(18px, 3vw, 21px);
            font-weight: 750;
            letter-spacing: -.03em;
        }

        .brand-copy p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 18px;
        }

        nav a {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: #9ab0ca;
            font-size: 14px;
            font-weight: 650;
            text-decoration: none;
            transition: color .18s ease, background .18s ease, border-color .18s ease;
        }

        nav a:hover {
            border-color: #244766;
            color: #e7faff;
            background: #102640;
        }

        nav a.active {
            border-color: #1baaca66;
            color: #8df1ff;
            background: #0d3448;
            box-shadow: inset 0 0 18px #18c8e20d;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
        }

        .content-panel {
            min-height: 360px;
            padding: clamp(22px, 4vw, 38px);
            border: 1px solid #29415e;
            border-radius: 20px;
            background: linear-gradient(145deg, #0d1e33f5, #09182af5);
            box-shadow: 0 24px 70px #00000038, inset 0 1px #ffffff08;
            backdrop-filter: blur(14px);
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            margin-bottom: 25px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .16em;
        }

        .page-heading h2,
        .form-heading h2,
        main > h2 {
            margin: 0;
            color: var(--ink);
            font-size: clamp(23px, 3vw, 30px);
            letter-spacing: -.04em;
        }

        .page-description,
        .form-heading > p:last-child {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .heading-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 11px;
        }

        .record-count {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            gap: 8px;
            padding: 0 13px;
            border: 1px solid #24415c;
            border-radius: 999px;
            color: #a9c5df;
            background: #0b2034;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .count-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px #36d8f2a6;
        }

        .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 14px;
            border: 1px solid #31516d;
            border-radius: 10px;
            color: #c9daeb;
            background: #122841;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .18s ease, filter .18s ease, border-color .18s ease;
        }

        .button:hover {
            transform: translateY(-1px);
            border-color: #4aaec2;
            filter: brightness(1.12);
        }

        .button:focus-visible,
        nav a:focus-visible {
            outline: 3px solid #36d8f278;
            outline-offset: 3px;
        }

        .button-primary {
            border-color: #29c5df;
            color: #051521;
            background: linear-gradient(120deg, #42e1e9, #39aaf5);
            box-shadow: 0 7px 22px #14b8cf24;
        }

        .button-danger {
            min-height: 33px;
            border-color: #6b3546;
            color: #ff9baa;
            background: #351c2a;
        }

        .button-small {
            min-height: 32px;
            padding: 0 11px;
            font-size: 12px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead th {
            padding: 14px 16px;
            border-bottom: 1px solid #29415c;
            color: #91aac5;
            background: #10243a;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody td {
            padding: 15px 16px;
            border-bottom: 1px solid #1b314a;
            color: #ccdaea;
            font-size: 14px;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:not(.empty-row):hover td {
            background: #10253b;
        }

        .student-form-panel {
            width: min(100%, 740px);
            margin: 0 auto;
        }

        .form-heading {
            margin-bottom: 24px;
        }

        .student-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px;
        }

        .form-field label {
            display: block;
            margin-bottom: 8px;
            color: #c0d0e2;
            font-size: 13px;
            font-weight: 650;
        }

        .form-field input {
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            border: 1px solid #2b4562;
            border-radius: 10px;
            outline: none;
            color: var(--ink);
            background: #081629;
            font: inherit;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .form-field input::placeholder {
            color: #607995;
        }

        .form-field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px #36d8f21c;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            grid-column: 1 / -1;
            margin-top: 5px;
        }

        .inline-form {
            margin: 0;
        }

        .empty-row td {
            padding: 44px 18px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 600px) {
            body {
                padding: 24px 14px;
            }

            .site-header {
                margin-bottom: 22px;
            }

            .content-panel {
                padding: 22px 16px;
                border-radius: 16px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .heading-actions {
                justify-content: flex-start;
            }

            .student-form {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .form-actions {
                grid-column: auto;
            }

            thead th,
            tbody td {
                padding-right: 13px;
                padding-left: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="site-header">
        <div class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                <path d="m2 9 10-5 10 5-10 5L2 9Z" />
                <path d="M6 11v4.5c3.5 2.5 8.5 2.5 12 0V11M22 9v5" />
            </svg>
        </div>
        <div class="brand-copy">
            <h1>ระบบจัดการนักเรียน</h1>
            <p>Student Management System</p>
        </div>
    </header>

    <nav aria-label="เมนูหลัก">
        <a href="Index.php?page=student"
           aria-current="<?= $page === 'student' ? 'page' : 'false' ?>"
           class="<?= $page === 'student' ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="9" cy="8" r="3.5" />
                <path d="M2.5 20c0-3.3 2.8-5.5 6.5-5.5s6.5 2.2 6.5 5.5M16 5.5a3.5 3.5 0 0 1 0 6.8M18 14.8c2.2.8 3.5 2.6 3.5 5.2" />
            </svg>
            นักเรียน
        </a>

        <a href="Index.php?page=major"
           aria-current="<?= $page === 'major' ? 'page' : 'false' ?>"
           class="<?= $page === 'major' ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="m2 9 10-5 10 5-10 5L2 9Z" />
                <path d="M6 11v4.5c3.5 2.5 8.5 2.5 12 0V11M22 9v5" />
            </svg>
            สาขาวิชา
        </a>
    </nav>

    <main class="content-panel">

    <?php

    if ($page === 'student') {

        $controller = new StudentController();

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            default:
                echo "<h2>ไม่พบคำสั่งที่ต้องการ</h2>";
                break;
        }

    } elseif ($page === 'major') {

        $controller = new MajorController();
        $controller->index();

    } else {

        echo "<h2>ไม่พบหน้าที่ต้องการ</h2>";

    }

    ?>

    </main>

</div>

</body>
</html>