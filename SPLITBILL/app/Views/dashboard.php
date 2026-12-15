<div class="stats">
<?php foreach (['Total pengeluaran'=>$money($total),'Utang saya'=>$money($debt),'Piutang saya'=>$money($credit),'Saldo bersih'=>$money($credit-$debt)] as $label=>$value): ?>
<div class="panel"><span><?= $label ?></span><strong><?= $value ?></strong></div>
<?php endforeach ?>
</div>
<?php if ($pending): ?><a class="d-block alert alert-warning" href="?page=bills&status=Menunggu"><?= $pending ?> pembayaran menunggu verifikasi →</a><?php endif ?>
<div class="grid">
<section class="panel">
<div class="line spread"><h2>Transaksi terbaru</h2><a href="?page=expenses">Lihat semua →</a></div>
<?php if (!$expenses): ?><p>Belum ada transaksi. Tambahkan pengeluaran pertama grup ini.</p><?php endif ?>
<?php foreach (array_slice($expenses,0,5,true) as $id=>$e): ?>
<div class="item">
<div><b><?= esc($e['title']) ?></b><small><?= esc($members[$e['paid_by']]) ?> · <?= date('d M Y',strtotime($e['expense_date'])) ?></small></div>
<div class="text-end"><b><?= $money($e['amount']) ?></b><small><?= isset($outstanding[$id])?'Belum lunas':'Lunas' ?></small></div>
</div>
<?php endforeach ?>
</section>
<section class="panel">
<h2>Pengeluaran per kategori</h2>
<?php if (!$chart): ?><p>Grafik akan muncul setelah ada transaksi.</p><?php endif ?>
<?php arsort($chart); foreach ($chart as $category=>$sum): $rate=$sum*100/$total; ?>
<div class="line spread"><b><?= esc((string)$category) ?></b><span><?= $money($sum) ?> · <?= round($rate) ?>%</span></div>
<div class="progress mb-4 mt-2" role="progressbar" aria-label="<?= esc((string)$category,'attr') ?>" aria-valuenow="<?= round($rate) ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:<?= $rate ?>%"></div></div>
<?php endforeach ?>
<a href="?page=laporan">Buka laporan →</a>
</section>
</div>
<section class="panel mt-4">
<div class="line spread"><h2>Pengeluaran bulanan</h2><span><?= count($expenses) ?> transaksi</span></div>
<?php foreach (array_slice($monthly,0,12,true) as $month=>$sum): ?>
<div class="line spread"><b><?= $month ?></b><span><?= $money($sum) ?></span></div>
<div class="progress mb-3"><div class="progress-bar" style="width:<?= 100*$sum/max($monthly) ?>%"></div></div>
<?php endforeach ?>
<?php if (!$monthly) echo 'Belum ada data bulanan.'; ?>
</section>
<section class="panel mt-4"><div class="line spread"><h2>Aktivitas terbaru</h2><a href="?page=aktivitas">Buka aktivitas →</a></div>
<?php foreach (array_slice($events,0,4) as $event): ?><div class="item"><?= esc(($members[$event['actor']]??'Anggota').' '.$event['message']) ?><small><?= $event['created_at'] ?></small></div><?php endforeach ?>
<?php if (!$events) echo 'Belum ada aktivitas baru.'; ?></section>