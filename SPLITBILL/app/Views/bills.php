<?php
$status=$_GET['status']??'';
$pay=function($action,$id,$token='') use ($form) {
    $form($action,$id); ?>
<input type="hidden" name="token" value="<?= $token ?>">
<label>Metode<select name="method"><option>Tunai</option><option>Transfer</option><option>E-wallet</option></select></label>
<label>Tanggal bayar<input type="date" name="paid" required max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"></label>
<label>Bukti opsional · JPG/PNG hingga 1,5 MB<input type="file" name="image" accept="image/png,image/jpeg"></label>
<label>Catatan<input name="note" maxlength="240"></label>
<button class="btn primary">Saya sudah bayar</button></form>
<?php }; ?>
<div class="grid">
<section class="panel">
<h2>Saldo dengan teman</h2>
<p>Tagihan dua arah dijumlahkan agar cukup satu transfer per pasangan. Pengajuan yang menunggu verifikasi dihitung terpisah.</p>
<?php if (!$pairs): ?><p>Tidak ada tagihan terbuka.</p><?php endif ?>
<?php foreach ($pairs as $mid=>$pair): ?>
<div class="transaction">
<b><?= esc($members[$mid]) ?></b> · <?= $pair['amount']<0?'Kamu terima':($pair['amount']?'Kamu bayar':'Impas') ?> <?= $money(abs($pair['amount'])) ?>
<small><?= count($pair['ids']) ?> bagian terbuka</small>
<?php if ($pair['amount']>=0 && count($pair['ids'])>1): ?>
<details><summary>Ajukan pelunasan bersama</summary><?php $pay('net',$mid,$pair['token']) ?></details>
<?php endif ?></div>
<?php endforeach ?>
<h2 class="mt-4">Rincian per transaksi</h2>
<?php foreach ($expenses as $id=>$e) foreach ($shares[$id] as $mid=>$s):
if ($s['status']==='Sendiri' || (!$admin && $mid!=$ledger->me && $e['paid_by']!=$ledger->me)) continue; ?>
<div class="transaction"><b><?= esc($e['title']) ?> · <?= $money($s['amount']) ?></b>
<small><?= esc($members[$mid].' → '.$members[$e['paid_by']]) ?> · <?= $e['expense_date'] ?> · <?= $s['status'] ?></small>
<?php if ($mid==$ledger->me && $s['status']==='Belum'): ?>
<details><summary>Bayar tagihan ini</summary><?php $pay('submit',$s['id']) ?></details>
<?php endif ?></div>
<?php endforeach ?>
</section>
<section class="panel"><h2>Riwayat pembayaran saya</h2>
<div class="line mb-3"><?php foreach (['','Menunggu','Lunas','Ditolak','Dibatalkan'] as $v): ?>
<a class="btn <?= $status===$v?'primary':'soft' ?>" href="?page=bills&status=<?= $v ?>"><?= $v?:'Semua' ?></a>
<?php endforeach ?></div>
<?php $shown=0; foreach ($payments as $p): if ($status && $status!==$p['status']) continue; $shown++; ?>
<div class="transaction"><span class="pill <?= $p['status'] ?>"><?= $p['status'] ?></span>
<b>#<?= $p['id'] ?> · <?= $money($p['amount']) ?></b>
<small><?= esc($members[$p['sender']].' → '.$members[$p['receiver']]) ?> · <?= esc($p['method'].' · '.$p['paid']) ?></small>
<p><?= esc($p['note']??'') ?> <?= esc($p['reason']??'') ?></p>
<?php if ($p['attachment']): ?><a href="<?= site_url('proof/'.$p['id']) ?>" target="_blank" rel="noopener">Lihat bukti</a><?php endif ?>
<?php if ($p['status']==='Menunggu'):
if ($p['sender']==$ledger->me): $button('cancel','Batalkan pengajuan',$p['id']);
else: $button('verify','Verifikasi',$p['id']); ?>
<details><summary>Tolak pembayaran</summary><?php $form('reject',$p['id']) ?>
<label>Alasan<input name="reason" maxlength="240" required></label><button class="btn danger">Tolak</button></form></details>
<?php endif; endif ?></div>
<?php endforeach; if (!$shown) echo '<p>Belum ada pengajuan pada status ini.</p>'; ?>
</section></div>