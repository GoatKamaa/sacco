<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['timezone']);
session_name($config['session_name']);
session_start();
require __DIR__ . '/../core/Database.php';
require __DIR__ . '/../core/helpers.php';
require __DIR__ . '/../core/Auth.php';
require __DIR__ . '/../core/Ledger.php';
require __DIR__ . '/../core/View.php';
$page = preg_replace('/[^a-z_]/', '', $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'login'));
$routes = [
'login'=>'modules/auth/login.php','logout'=>'modules/auth/logout.php','dashboard'=>'modules/dashboard/index.php',
'members'=>'modules/members/index.php','member_create'=>'modules/members/create.php','member_view'=>'modules/members/view.php',
'deposits'=>'modules/deposits/index.php','deposit_create'=>'modules/deposits/create.php','shares'=>'modules/shares/index.php','share_create'=>'modules/shares/create.php',
'loans'=>'modules/loans/index.php','loan_create'=>'modules/loans/create.php','loan_view'=>'modules/loans/view.php','loan_approve'=>'modules/loans/approve.php','loan_repay'=>'modules/loans/repay.php',
'accounting'=>'modules/accounting/index.php','journal_create'=>'modules/accounting/create.php','welfare'=>'modules/welfare/index.php','welfare_create'=>'modules/welfare/create.php',
'reports'=>'modules/reports/index.php','settings'=>'modules/settings/index.php'];
$file = $routes[$page] ?? null;
if (!$file || !is_file(__DIR__ . '/../' . $file)) { http_response_code(404); exit('Page not found'); }
require __DIR__ . '/../' . $file;
