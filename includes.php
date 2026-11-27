<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_login() { if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } }
function require_admin() { require_login(); if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Admin access required.'); } }
