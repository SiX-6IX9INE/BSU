<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

function is_project_dir(string $path): bool
{
    return is_file($path . '/index.php')
        || is_file($path . '/index.html')
        || is_file($path . '/public/index.php')
        || is_file($path . '/.htaccess');
}

$projects = [];
foreach (scandir(__DIR__) ?: [] as $entry) {
    if ($entry === '.' || $entry === '..' || $entry[0] === '.') {
        continue;
    }
    $full = __DIR__ . DIRECTORY_SEPARATOR . $entry;
    if (is_dir($full) && is_project_dir($full)) {
        $projects[] = $entry;
    }
}
natcasesort($projects);
$projects = array_values($projects);

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// ไอคอน (stroke 24x24, ใช้ currentColor)
function icon(string $name): string
{
    $paths = [
        'folder' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M7 7h10v10"/>',
        'arrow-left' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
        'moon' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'inbox' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

$portfolio = 'https://portfolio.6ix9ine.dev/#projects';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project BSU — โปรเจกต์ทั้งหมด | 6IX</title>
    <meta name="description" content="รวมงานทุกชิ้นที่ทำส่งในมหาวิทยาลัยไว้ที่เดียว กดเข้าดูได้เลย">
    <meta name="theme-color" content="#fafafa" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#09090b" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%2309090b'/%3E%3Ctext x='32' y='44' font-family='system-ui,sans-serif' font-size='34' font-weight='700' fill='%23fafafa' text-anchor='middle'%3E6%3C/text%3E%3Crect x='22' y='50' width='20' height='4' rx='2' fill='%2360a5fa'/%3E%3C/svg%3E">

    <!-- ธีม 6IX (sync จาก htdocs/6ix-design → assets/6ix) -->
    <script src="<?= e($base) ?>/assets/6ix/theme.js"></script>
    <link rel="stylesheet" href="<?= e($base) ?>/assets/6ix/tokens.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: rgb(var(--c-bg)); --surface: rgb(var(--c-surface)); --surface-2: rgb(var(--c-surface-2));
            --line: rgb(var(--c-line)); --line-strong: rgb(var(--c-line-strong));
            --text: rgb(var(--c-fg)); --muted: rgb(var(--c-fg-muted)); --subtle: rgb(var(--c-fg-subtle));
            --accent: rgb(var(--c-accent)); --accent-soft: rgb(var(--c-accent-soft));
            --ok: rgb(var(--c-success)); --ok-soft: rgb(var(--c-success-soft));
            --shadow: 0 16px 40px -20px rgb(var(--shadow-color) / calc(var(--shadow-strength) * 2));
            --mono: 'JetBrains Mono', ui-monospace, monospace;
            color-scheme: light;
        }
        :root.dark { color-scheme: dark; }

        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; flex-direction: column;
            font-family: 'Noto Sans Thai', ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.7;
            background: var(--bg); color: var(--text); -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
        .wrap { width: 100%; max-width: 1080px; margin: 0 auto; padding: 0 16px; }
        @media (min-width: 768px) { .wrap { padding: 0 24px; } }
        svg { width: 18px; height: 18px; flex: none; }

        /* แถบบน */
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-top: 16px; padding-bottom: 16px; }
        .brand { display: inline-flex; align-items: baseline; gap: 8px; font-weight: 700; font-size: 1.1rem; text-decoration: none; }
        .brand .ix { color: var(--accent); }
        .brand small { font-size: .8rem; font-weight: 500; color: var(--muted); }
        .top-actions { display: flex; align-items: center; gap: 4px; }
        .link-btn { display: inline-flex; align-items: center; gap: 6px; min-height: 40px; padding: 0 12px; border-radius: 10px;
            font-size: .9rem; color: var(--muted); text-decoration: none; transition: background .15s, color .15s; }
        .link-btn:hover { background: var(--surface-2); color: var(--text); }
        .theme-btn { display: inline-grid; place-items: center; width: 40px; height: 40px; border: 0; border-radius: 10px;
            background: transparent; color: var(--muted); cursor: pointer; transition: background .15s, color .15s; }
        .theme-btn:hover { background: var(--surface-2); color: var(--text); }
        .theme-btn .i-sun, :root.dark .theme-btn .i-moon { display: none; }
        :root.dark .theme-btn .i-sun { display: block; }

        /* หัวหน้า */
        .hero { padding: 48px 0 32px; }
        .kicker { margin: 0; font-size: .875rem; font-weight: 600; color: var(--accent); }
        h1 { margin: 8px 0 0; font-size: clamp(2.25rem, 6vw, 3rem); line-height: 1.2; font-weight: 600; }
        .lead { margin: 12px 0 0; max-width: 640px; font-size: 1.1rem; color: var(--muted); }
        .meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 2px 10px; border-radius: 999px;
            font-size: .75rem; font-weight: 600; background: var(--surface-2); color: var(--muted); }
        .badge.ok { background: var(--ok-soft); color: var(--ok); }
        .badge.ok::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge.mono { font-family: var(--mono); font-weight: 500; border: 1px solid var(--line); background: var(--surface); }

        /* รายการโปรเจกต์ */
        .grid { list-style: none; margin: 0; padding: 0 0 64px; display: grid; gap: 16px;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
        .card { display: flex; align-items: center; gap: 16px; height: 100%; padding: 20px;
            border: 1px solid var(--line); border-radius: 14px; background: var(--surface); text-decoration: none;
            transition: border-color .15s, box-shadow .15s; animation: up .3s cubic-bezier(.16,1,.3,1) both; }
        .card:hover { border-color: var(--line-strong); box-shadow: var(--shadow); }
        .card .ficon { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: 10px;
            background: var(--accent-soft); color: var(--accent); }
        .card .ficon svg { width: 22px; height: 22px; }
        .card .body { flex: 1; min-width: 0; }
        .card .name { display: block; font-size: 1.15rem; font-weight: 600; line-height: 1.4; }
        .card .path { display: block; margin-top: 2px; font-family: var(--mono); font-size: .8rem; color: var(--subtle);
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .card .go { display: inline-flex; color: var(--subtle); transition: color .15s, transform .15s; }
        .card:hover .go { color: var(--text); transform: translate(2px, -2px); }
        @keyframes up { from { opacity: 0; transform: translateY(8px); } }

        .empty { margin: 0 0 64px; padding: 48px 24px; text-align: center; border: 1px dashed var(--line-strong); border-radius: 14px; }
        .empty .ficon { display: inline-grid; place-items: center; width: 48px; height: 48px; border-radius: 12px;
            background: var(--surface-2); color: var(--muted); }
        .empty .ficon svg { width: 24px; height: 24px; }
        .empty h2 { margin: 16px 0 4px; font-size: 1.15rem; }
        .empty p { margin: 0; color: var(--muted); font-size: .9rem; }

        footer { margin-top: auto; border-top: 1px solid var(--line); }
        footer .wrap { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; padding-top: 20px; padding-bottom: 24px;
            font-size: .85rem; color: var(--subtle); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="wrap topbar">
        <a class="brand" href="<?= e($base) ?>/">
            <span>6<span class="ix">IX</span></span><small>BSU</small>
        </a>
        <div class="top-actions">
            <a class="link-btn" href="<?= e($portfolio) ?>"><?= icon('arrow-left') ?>ผลงานทั้งหมด</a>
            <button class="theme-btn" type="button" data-6ix-theme-toggle aria-label="สลับโหมดสว่าง/มืด">
                <span class="i-moon"><?= icon('moon') ?></span><span class="i-sun"><?= icon('sun') ?></span>
            </button>
        </div>
    </header>

    <main class="wrap">
        <section class="hero">
            <p class="kicker">Project BSU</p>
            <h1>โปรเจกต์ทั้งหมด</h1>
            <p class="lead">รวมงานทุกชิ้นที่ทำส่งในมหาวิทยาลัย กดที่การ์ดเพื่อเปิดดูในแท็บใหม่</p>
            <div class="meta">
                <span class="badge ok"><?= count($projects) ?> โปรเจกต์</span>
                <span class="badge mono"><?= e($base ?: '/') ?></span>
            </div>
        </section>

        <?php if (empty($projects)): ?>
            <div class="empty">
                <span class="ficon"><?= icon('inbox') ?></span>
                <h2>ยังไม่มีโปรเจกต์</h2>
                <p>เพิ่มโฟลเดอร์โปรเจกต์ (ที่มี index.php หรือ index.html) ไว้ในโฟลเดอร์นี้ แล้วจะแสดงที่นี่อัตโนมัติ</p>
            </div>
        <?php else: ?>
            <ul class="grid">
                <?php foreach ($projects as $i => $name): ?>
                    <li>
                        <a class="card" href="<?= e($base . '/' . rawurlencode($name) . '/') ?>" target="_blank" rel="noopener" style="animation-delay: <?= $i * 60 ?>ms">
                            <span class="ficon"><?= icon('folder') ?></span>
                            <span class="body">
                                <span class="name"><?= e($name) ?></span>
                                <span class="path"><?= e($base . '/' . $name . '/') ?></span>
                            </span>
                            <span class="go"><?= icon('arrow-up-right') ?></span>
                            <span class="sr-only">(เปิดในแท็บใหม่)</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>

    <footer>
        <div class="wrap">
            <span>© <?= date('Y') ?> 6IX9INE · Project BSU</span>
            <span><?= count($projects) ?> โปรเจกต์</span>
        </div>
    </footer>
</body>
</html>
