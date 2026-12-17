<?php
$money = fn($v) => 'Rp'.number_format($v,0,',','.');
$members = $ledger->members ?? [];
$admin = $ledger->admin ?? false;
$gid = $group['id'] ?? 0;
$form = static function($action,$id=0,$module='') use ($page,$gid) {
    $back = in_array($action,['categoryCreate','categoryUpdate','categoryDelete','submit','verify','rename','rotate','add','remove','theme','transfer','restore','archive','leave','cancel','net','reject','profile','edit','delete']) ? $page : 'home';
    echo '<form method="post" enctype="multipart/form-data" action="'.site_url('save').'">'.csrf_field();
    if ($page==='expenses') foreach (['q','from','to','category','payer','p'] as $k) {
        if (isset($_GET[$k]) && is_string($_GET[$k])) echo '<input type="hidden" name="filters['.$k.']" value="'.esc($_GET[$k],'attr').'">';
    }
    foreach (['action'=>$action,'id'=>$id,'module'=>$module,'page'=>$back,'group_id'=>$gid] as $key=>$value) {
        echo '<input type="hidden" name="'.$key.'" value="'.esc($value,'attr').'">';
    }
};
$button = static function($action,$text,$id=0,$module='') use ($form) {
    $form($action,$id,$module);
    $warn = in_array($action,['categoryDelete','remove','delete','rotate','transfer','leave','archive','verify','cancel']);
    echo '<button class="btn '.($warn?'danger':'soft').'" '.($warn?'data-confirm="'.$action.'"':'').'>'.esc($text).'</button></form>';
};
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SPLITBILL – Smart Expense Sharing</title>
<link rel="stylesheet" href="<?= base_url('bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('splitbill.css') ?>">
</head>
<body class="<?= isset($nav)?'signed':'' ?>">
<header><div class="wrap line spread">
<a href="./" class="brand"><svg width="34" height="34" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="11" fill="#5745dc"/><path d="M8 12H21L16 18H8Z" fill="white"/><path d="M28 24H15L20 18H28Z" fill="#adf9ca"/><path stroke="white" stroke-width="2.6" d="M13 29L23 7"/></svg>SPLITBILL</a>
<?php if (isset($user)): ?>
<div class="line"><a href="?page=profil"><?php if ($user['avatar']): ?><img class="avatar" alt="Profil" src="<?= esc($user['avatar'],'attr') ?>"><?php endif ?><span class="account"><?= esc($user['name']) ?></span></a><?php $button('logout','Keluar') ?></div>
<?php else: ?><span class="tagline">Smart Expense Sharing</span><?php endif ?>
</div></header>
<?php if (isset($nav)): ?>
<nav><div class="wrap navstrip">
<?php foreach ($nav as $key=>$label): ?>
<a <?= $key===$page?'aria-current="page"':'' ?> href="?page=<?= $key ?>"><?= $key==='expenses'?'<span class="d-none d-sm-inline">Riwayat </span>Transaksi':$label ?></a>
<?php endforeach ?>
</div></nav>
<?php endif ?>
<main class="wrap">
<?php foreach (['error'=>'danger','message'=>'success'] as $key=>$type) if ($msg=session()->getFlashdata($key)): ?>
<div class="alert alert-<?= $type ?>" role="status"><?= esc($msg) ?></div>
<?php endif ?>
<?php if (!isset($user)): $register=$page==='daftar'; ?>
<div class="auth">
<section class="hero">
<div class="eyebrow">Smart Expense Sharing</div>
<h1>Bayar bareng,<br><em>bagi rata.</em></h1>
<p>Dari makan siang sampai liburan, catat siapa yang bayar dan lihat bagian masing-masing.</p>
<div class="ticket">
<div class="line spread"><b>Makan siang</b><b>Rp120.000</b></div>
<div class="line spread"><div class="avatars"><span>A</span><span>D</span><span>R</span></div><span>3 orang</span></div>
<div class="line spread"><span>Bagian per orang</span><strong>Rp40.000</strong></div>
</div>
</section>
<section class="login">
<h2><?= $register?'Buat akun':'Selamat datang' ?></h2>
<p><?= $register?'Mulai bagi pengeluaran dengan temanmu.':'Masuk untuk melihat transaksi grupmu.' ?></p>
<?php $form($register?'register':'login'); if ($register): ?>
<label>Nama<input name="name" required maxlength="80" autocomplete="name"></label>
<?php endif ?>
<label>Email<input type="email" name="email" autocomplete="email" required placeholder="nama@kampus.ac.id"></label>
<label>Kata sandi<input type="password" name="password" autocomplete="<?= $register?'new-password':'current-password' ?>" required minlength="8" maxlength="72" placeholder="Minimal 8 karakter"></label>
<button class="btn primary w-100"><?= $register?'Daftar':'Masuk' ?></button>
</form>
<p class="text-center mt-4"><?= $register?'Sudah punya akun?':'Belum punya akun?' ?> <a href="?page=<?= $register?'login':'daftar' ?>"><?= $register?'Masuk':'Daftar' ?></a></p>
</section></div>
<?php else: ?>
<div class="line spread mb-4">
<div>
<?php if ($gid): ?><div class="eyebrow"><?= esc($group['name']) ?> · <?= $admin?'Admin':'User' ?></div><?php endif ?>
<h1><?= $nav[$page] ?? ($page==='profil'?'Profil':'Mulai dengan grup') ?></h1>
</div>
<?php if ($page==='expenses'): ?><a class="btn primary d-lg-none" href="#entry">＋ Tambah transaksi</a>
<?php elseif ($page==='home'): ?><a class="btn primary" href="?page=expenses#entry">＋ Tambah transaksi</a><?php endif ?>
</div>
<?php
if (!empty($group['archived'])) echo '<div class="alert alert-warning">Grup diarsipkan. Admin dapat mengaktifkannya kembali lewat menu Grup.</div>';
switch ($page) {
    case 'kategori': include __DIR__.'/categories.php'; break;
    case 'profil': include __DIR__.'/profile.php'; break;
    case 'aktivitas': include __DIR__.'/activity.php'; break;
    case 'grup': include __DIR__.'/groups.php'; break;
    case 'home': include __DIR__.'/dashboard.php'; break;
    case 'bills': include __DIR__.'/bills.php'; break;
    case 'expenses':
    case 'laporan':
        include __DIR__.'/filters.php';
        if ($page==='expenses') include __DIR__.'/items.php';
        else {
            echo '<a class="btn primary mb-3" href="'.esc(site_url('pdf').'?'.http_build_query($filter),'attr').'">Unduh PDF</a>';
            include __DIR__.'/report.php';
        }
}
endif;
?>
</main>
<dialog id="confirmBox"><h2>Konfirmasi</h2><p></p><form method="dialog" class="line"><button class="btn soft" value="no">Batal</button><button class="btn primary" value="yes">Lanjutkan</button></form></dialog>
<script src="<?= base_url('app.js') ?>"></script>
</body>
</html>