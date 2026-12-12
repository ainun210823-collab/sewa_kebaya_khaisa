<?php
require_once __DIR__.'/config.php';
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n){ return 'Rp'.number_format((float)$n,0,',','.'); }
function admin(){ return !empty($_SESSION['admin']); }
function wajib_login(){ if(!admin()){ header('Location: login.php'); exit; } }
function wa_link($text='Halo Khaisa, saya ingin bertanya tentang penyewaan outfit.'){
 return 'https://wa.me/6281234567890?text='.rawurlencode($text);
}
