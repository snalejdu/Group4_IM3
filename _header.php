<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'EventHub') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
/* ── Reset & Root ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --ink:      #0f1117;
    --ink-2:    #3d4151;
    --ink-3:    #8891a8;
    --paper:    #f7f5f0;
    --white:    #ffffff;
    --accent:   #c8552a;
    --accent-l: #e8724a;
    --success:  #2d7a5f;
    --border:   #e2ddd5;
    --shadow:   0 2px 8px rgba(15,17,23,.07), 0 8px 32px rgba(15,17,23,.05);
    --shadow-lg:0 4px 16px rgba(15,17,23,.10), 0 16px 48px rgba(15,17,23,.08);
    --radius:   12px;
    --serif:    'DM Serif Display', Georgia, serif;
    --sans:     'DM Sans', system-ui, sans-serif;
    --transition: .2s cubic-bezier(.4,0,.2,1);
}

html { font-size: 16px; scroll-behavior: smooth; }

body {
    font-family: var(--sans);
    background: var(--paper);
    color: var(--ink);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ── Background texture ── */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(200,85,42,.06) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(200,85,42,.04) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

/* ── Nav ── */
nav {
    position: sticky; top: 0; z-index: 100;
    background: rgba(247,245,240,.92);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    padding: 0 2rem;
}

.nav-inner {
    max-width: 1100px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
}

.nav-brand {
    font-family: var(--serif);
    font-size: 1.5rem;
    color: var(--ink);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .5rem;
}

.nav-brand span { color: var(--accent); }

.nav-links { display: flex; gap: .25rem; }

.nav-links a {
    font-size: .875rem;
    font-weight: 500;
    color: var(--ink-2);
    text-decoration: none;
    padding: .45rem .85rem;
    border-radius: 8px;
    transition: background var(--transition), color var(--transition);
}

.nav-links a:hover { background: var(--border); color: var(--ink); }
.nav-links a.active { background: var(--ink); color: var(--white); }

/* ── Page wrapper ── */
.page {
    flex: 1;
    position: relative;
    z-index: 1;
    max-width: 1100px;
    width: 100%;
    margin: 0 auto;
    padding: 3rem 2rem;
}

/* ── Page heading ── */
.page-title {
    font-family: var(--serif);
    font-size: 2.5rem;
    color: var(--ink);
    margin-bottom: .4rem;
    line-height: 1.15;
}

.page-title em { color: var(--accent); font-style: italic; }
.page-subtitle { color: var(--ink-3); font-size: .95rem; margin-bottom: 2.5rem; }

/* ── Card ── */
.card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
    animation: fadeUp .4s both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Form styles ── */
.form-body { padding: 2rem 2.5rem; }

.form-group { margin-bottom: 1.5rem; }

label {
    display: block;
    font-size: .8rem;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--ink-2);
    margin-bottom: .45rem;
}

input[type="text"],
input[type="email"],
input[type="date"],
select {
    width: 100%;
    padding: .75rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: var(--sans);
    font-size: .95rem;
    color: var(--ink);
    background: var(--white);
    transition: border-color var(--transition), box-shadow var(--transition);
    appearance: none;
    -webkit-appearance: none;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(200,85,42,.12);
}

select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238891a8' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right .85rem center;
    padding-right: 2.5rem;
}

/* ── Buttons ── */
.btn {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-family: var(--sans);
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: transform var(--transition), box-shadow var(--transition), background var(--transition);
}

.btn:active { transform: translateY(1px); }

.btn-primary {
    background: var(--ink);
    color: var(--white);
}
.btn-primary:hover { background: var(--ink-2); box-shadow: var(--shadow); }

.btn-accent {
    background: var(--accent);
    color: var(--white);
}
.btn-accent:hover { background: var(--accent-l); box-shadow: 0 4px 16px rgba(200,85,42,.3); }

.btn-ghost {
    background: transparent;
    color: var(--ink-2);
    border: 1.5px solid var(--border);
}
.btn-ghost:hover { background: var(--paper); color: var(--ink); }

.btn-danger {
    background: transparent;
    color: #b91c1c;
    border: 1.5px solid #fecaca;
    padding: .4rem .85rem;
    font-size: .8rem;
}
.btn-danger:hover { background: #fef2f2; }

.btn-sm {
    padding: .4rem .85rem;
    font-size: .8rem;
}

/* ── Flash / Alert ── */
.alert {
    padding: .85rem 1.2rem;
    border-radius: 8px;
    font-size: .9rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid;
    animation: fadeUp .3s both;
}
.alert-success { background: #ecfdf5; color: var(--success); border-color: var(--success); }
.alert-error   { background: #fef2f2; color: #b91c1c;       border-color: #b91c1c; }

/* ── Table ── */
.table-wrap { overflow-x: auto; }

table { width: 100%; border-collapse: collapse; }

thead tr { border-bottom: 2px solid var(--border); }

th {
    padding: .85rem 1.2rem;
    font-size: .75rem;
    font-weight: 600;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--ink-3);
    text-align: left;
    white-space: nowrap;
}

td { padding: 1rem 1.2rem; font-size: .9rem; color: var(--ink-2); border-bottom: 1px solid var(--border); vertical-align: middle; }

tbody tr { transition: background var(--transition); }
tbody tr:hover { background: var(--paper); }
tbody tr:last-child td { border-bottom: none; }

td strong { color: var(--ink); font-weight: 600; }

.badge {
    display: inline-block;
    padding: .25rem .65rem;
    border-radius: 99px;
    font-size: .75rem;
    font-weight: 600;
    background: rgba(200,85,42,.1);
    color: var(--accent);
}

/* ── Empty state ── */
.empty {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--ink-3);
}
.empty svg { margin-bottom: 1rem; opacity: .4; }
.empty p { font-size: 1rem; }

/* ── Actions row ── */
.actions { display: flex; gap: .5rem; align-items: center; }

/* ── Footer ── */
footer {
    text-align: center;
    padding: 1.5rem;
    font-size: .8rem;
    color: var(--ink-3);
    border-top: 1px solid var(--border);
    background: var(--white);
    position: relative; z-index: 1;
}

/* ── Responsive ── */
@media (max-width: 640px) {
    .page { padding: 1.5rem 1rem; }
    .page-title { font-size: 1.8rem; }
    .form-body { padding: 1.5rem; }
    .nav-links a { display: none; }
    .nav-links a.active { display: inline-flex; }
}
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
    <a href="index.php" class="nav-brand">Event<span>Hub</span></a>
    <div class="nav-links">
      <a href="index.php"       <?= (basename($_SERVER['PHP_SELF']) === 'index.php')      ? 'class="active"' : '' ?>>Registrations</a>
      <a href="users.php"       <?= (basename($_SERVER['PHP_SELF']) === 'users.php')      ? 'class="active"' : '' ?>>Users</a>
      <a href="events.php"      <?= (basename($_SERVER['PHP_SELF']) === 'events.php')     ? 'class="active"' : '' ?>>Events</a>
      <a href="add_user.php"    <?= (basename($_SERVER['PHP_SELF']) === 'add_user.php')   ? 'class="active"' : '' ?>>Add User</a>
      <a href="add_event.php"   <?= (basename($_SERVER['PHP_SELF']) === 'add_event.php')  ? 'class="active"' : '' ?>>Add Event</a>
      <a href="create.php"      <?= (basename($_SERVER['PHP_SELF']) === 'create.php')     ? 'class="active"' : '' ?>>Register</a>
    </div>
  </div>
</nav>
