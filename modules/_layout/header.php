<?php $user = Auth::user(); $flashes = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? config('app_name')) ?></title><link rel="stylesheet" href="<?= url('assets/css/app.css') ?>"></head><body>
<?php if ($user): ?>
<aside class="sidebar"><div class="brand">Umoja SACCO</div><nav>
<a href="<?= url('index.php?page=dashboard') ?>">Dashboard</a>
<a href="<?= url('index.php?page=members') ?>">Members</a>
<a href="<?= url('index.php?page=deposits') ?>">Deposits</a>
<a href="<?= url('index.php?page=shares') ?>">Share Capital</a>
<a href="<?= url('index.php?page=loans') ?>">Loans</a>
<a href="<?= url('index.php?page=accounting') ?>">Accounting</a>
<a href="<?= url('index.php?page=welfare') ?>">Welfare</a>
<a href="<?= url('index.php?page=reports') ?>">Reports</a>
<a href="<?= url('index.php?page=settings') ?>">Settings</a>
<a href="<?= url('index.php?page=logout') ?>">Logout</a>
</nav></aside>
<main class="main"><header class="topbar"><button id="menuBtn">☰</button><div><strong><?= e($user['full_name']) ?></strong><small><?= e($user['role_name'] ?? '') ?></small></div></header>
<?php else: ?><main class="auth-main"><?php endif; ?>
<?php foreach ($flashes as $f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?>
