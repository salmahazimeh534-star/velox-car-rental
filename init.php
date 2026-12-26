<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function go($url) { header("Location: $url"); exit; }
function need_login() { if (empty($_SESSION['user_id'])) go('login.php'); }
function need_admin() { need_login(); if ($_SESSION['role'] !== 'admin') go('index.php'); }
function token_field() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }
function check_token() { if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) die('Invalid request.'); }
