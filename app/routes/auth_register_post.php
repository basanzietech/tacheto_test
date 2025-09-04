<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';

if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.base_url('auth/register')); exit; }
verify_csrf();

$email = trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');
$confirm = (string)($_POST['confirm'] ?? '');

if(!$email || !$password){ $_SESSION['error']='Jaza barua pepe na neno siri.'; header('Location: '.base_url('auth/register')); exit; }
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){ $_SESSION['error']='Barua pepe si sahihi.'; header('Location: '.base_url('auth/register')); exit; }
if(strlen($password) < 6){ $_SESSION['error']='Neno siri liwe angalau herufi 6.'; header('Location: '.base_url('auth/register')); exit; }
if($password !== $confirm){ $_SESSION['error']='Maneno siri hayalingani.'; header('Location: '.base_url('auth/register')); exit; }

$exists = q_one('SELECT id FROM users WHERE email = ?', [$email]);
if($exists){ $_SESSION['error']='Barua pepe tayari imeshasajiliwa.'; header('Location: '.base_url('auth/register')); exit; }

$hash = password_hash($password, PASSWORD_DEFAULT);
q_run('INSERT INTO users (email,password_hash,role) VALUES (?,?,?)', [$email,$hash,'admin']);

$_SESSION['success']='Akaunti imesajiliwa. Tafadhali ingia.';
header('Location: '.base_url('auth/login')); 