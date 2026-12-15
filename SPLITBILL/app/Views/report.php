<?php
$money = fn($v)=>'Rp'.number_format($v,0,',','.');
$period = ($filter['from'] ?? 'Awal').' s.d. '.($filter['to'] ?? 'akhir data');
?>
<section class="panel">
<h2><span style="padding:6px;background:#5542cf;color:white">SPLITBILL</span> · <?= esc($group['name']) ?></h2>
<p><?= $ledger->admin?'Laporan pengeluaran grup':'Laporan pribadi · '.esc($user['name']) ?><br>
<?= esc($period) ?>
<?php foreach (['q'=>'Judul','category'=>'Kategori','payer'=>'Pembayar'] as $key=>$label) if (isset($filter[$key])): ?>
 · <?= $label ?> <?= esc($key==='payer'?($ledger->members[$filter[$key]]??'-'):$filter[$key]) ?>
<?php endif ?>
</p>
<div class="table-responsive">
<table style="width:100%;font-size:13px;text-align:left;border-collapse:collapse" cellpadding="7">
<thead><tr style="background:#eeebff"><th>Tanggal</th><th>Transaksi</th><th>Pembayar</th><th><?= $ledger->admin?'Nominal':'Bagian saya' ?></th></tr></thead>
<tbody>
<?php foreach ($expenses as $id=>$e): ?>
<tr><td><?= esc($e['expense_date']) ?></td><td><?= esc($e['title'].' / '.$e['category']) ?></td><td><?= esc($ledger->members[$e['paid_by']]) ?></td><td><?= $money($e['amount']) ?></td></tr>
<tr><td colspan="4" style="border-bottom:1px solid #ddd;color:#495467">
<?php foreach ($shares[$id] as $mid=>$s): ?>
<?= esc($ledger->members[$mid]).' '.$money($s['amount']).' ('.($s['status']==='Sendiri'?'Bagian pembayar':$s['status']).') ' ?>
<?php endforeach ?></td></tr>
<?php endforeach ?>
</tbody></table></div>
<h3 style="margin-top:18px">Total <?= $money($total) ?></h3>
<h3>Pengeluaran per kategori</h3>
<?php foreach ($chart as $label=>$amount): ?>
<div><?= esc((string)$label) ?> · <?= $money($amount) ?><div style="background:#6758da;height:7px;margin:6px 0 10px;width:<?= 100*$amount/$total ?>%"></div></div>
<?php endforeach ?>
<?php if ($ledger->admin): ?>
<h3>Rekap anggota</h3><table cellpadding="5" style="width:100%;font-size:13px"><tr><th>Nama</th><th>Dibayarkan</th><th>Bagian</th><th>Saldo terbuka</th></tr>
<?php foreach ($balances as $mid=>$balance):
$paid=$portion=0;
foreach ($expenses as $id=>$expense) {
    if ($expense['paid_by']==$mid) $paid+=$expense['amount'];
    $portion+=$shares[$id][$mid]['amount']??0;
}
?>
<tr><td><?= esc($ledger->members[$mid]) ?></td><td><?= $money($paid) ?></td><td><?= $money($portion) ?></td><td><?= $money($balance) ?></td></tr>
<?php endforeach ?></table>
<?php endif ?></section>