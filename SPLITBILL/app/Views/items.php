<?php
$can = fn($r)=>!$ledger->archived && !isset($locked[$r['id']]) && ($admin || $r['created_by']==$ledger->me);
$edit = $expenses[(int)($_GET['edit']??0)] ?? [];
if ($edit && !$can($edit)) $edit=[];
$breakdown=json_decode($edit['breakdown']??'[]',true)??[];
$pages=max(1,(int)ceil(count($expenses)/8));
$current=max(1,min($pages,(int)($_GET['p']??1)));
$link=fn($params)=>esc('?'.http_build_query(['page'=>'expenses']+$filter+$params),'html');
$day='';
?>
<div class="grid">
<section class="panel">
<h2><?= count($expenses) ?> transaksi · <?= $money($total) ?></h2>
<?php if (!$expenses): ?><p>Belum ada transaksi yang cocok.</p><?php endif ?>
<?php foreach (array_slice($expenses,($current-1)*8,8,true) as $id=>$r):
if ($day!==$r['expense_date']): $day=$r['expense_date']; ?><h3 class="mt-4"><?= $day ?></h3><?php endif ?>
<?php $details=json_decode($r['breakdown']??'[]',true); ?>
<article class="transaction" style="border-left:4px solid <?= esc($r['color'],'attr') ?>;padding-left:14px">
<div class="line spread">
<div><b><?= $r['icon']==='Tag'?'':esc($r['icon']) ?> <?= esc($r['title']) ?></b><small><?= esc($r['expense_date'].' · '.$r['category']) ?></small></div>
<strong><?= $money($r['amount']) ?></strong>
</div>
<small>Dibayar oleh <?= esc($members[$r['paid_by']]) ?></small>
<details><summary>Rincian pembagian</summary>
<?php foreach ($shares[$id] as $mid=>$s): ?>
<div class="line spread my-2"><span><?= esc($members[$mid]) ?> <?= esc($details[$mid]['item']??'') ?> · <?= $money($s['amount']) ?></span><span class="pill <?= $s['status'] ?>"><?= $s['status']==='Sendiri'?'Bagian pembayar':$s['status'] ?></span></div>
<?php endforeach ?>
</details>
<?php if ($can($r)): ?>
<div class="line mt-2"><a href="<?= $link(['edit'=>$id,'p'=>$current]) ?>#entry">Edit</a><?php $button('delete','Hapus',$id,$page) ?></div>
<?php elseif (isset($locked[$id])): ?><small>Terkunci setelah konfirmasi pembayaran</small><?php endif ?>
</article>
<?php endforeach ?>
<?php if ($pages>1): ?><div class="line"><?php for ($i=1;$i<=$pages;$i++): ?><a class="btn <?= $current===$i?'primary':'soft' ?>" href="<?= $link(['p'=>$i]) ?>"><?= $i ?></a><?php endfor ?></div><?php endif ?>
</section>
<?php if (!$ledger->archived): ?>
<section id="entry" class="panel">
<h2><?= $edit?'Edit':'Tambah' ?> transaksi</h2>
<?php $form('edit',$edit['id']??0,$page) ?>
<label>Nama transaksi<input required name="title" maxlength="80" value="<?= esc($edit['title']??'','attr') ?>" placeholder="Misalnya Makan siang"></label>
<div class="row gx-3">
<label class="col-sm-6">Tanggal<input required type="date" name="date" value="<?= $edit['expense_date']??date('Y-m-d') ?>"></label>
<label class="col-sm-6">Kategori<select required name="category">
<option value="">Pilih kategori</option>
<?php foreach ($categories as $cat): ?>
<option <?= ($edit['category']??'')===$cat?'selected':'' ?> value="<?= esc($cat,'attr') ?>"><?= esc($cat) ?></option>
<?php endforeach ?>
</select></label>
<?php if (!$categories): ?><p><?= $admin?'<a href="?page=kategori">Tambah kategori</a>':'Minta Admin menambah kategori.' ?></p><?php endif ?>
</div>
<label>Nominal (Rp)<input required name="amount" type="text" inputmode="numeric" maxlength="15" value="<?= $edit['amount']??'' ?>" placeholder="120000"></label>
<label>Dibayar oleh<select name="member">
<?php foreach ($ledger->active as $id=>$name): ?>
<option value="<?= $id ?>" <?= ($edit['paid_by']??$ledger->me)==$id?'selected':'' ?>><?= esc($name) ?></option>
<?php endforeach ?>
</select></label>
<fieldset>
<legend>Pembagian</legend>
<label>Metode<select name="mode"><?php foreach (['equal'=>'Bagi rata','custom'=>'Nominal per orang','percent'=>'Persentase bulat','item'=>'Pesanan per orang'] as $k=>$v): ?>
<option value="<?= $k ?>" <?= ($edit['mode']??'')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach ?></select></label>
<?php foreach ($ledger->active as $id=>$name): ?>
<div class="participant"><label class="line">
<input type="checkbox" name="participants[]" value="<?= $id ?>" <?= !$edit || isset($shares[$edit['id']][$id])?'checked':'' ?>>
<?= esc($name) ?><output class="ms-auto"></output>
</label>
<input class="order" name="item[<?= $id ?>]" maxlength="80" placeholder="Daftar pesanan" value="<?= esc($breakdown[$id]['item']??'','attr') ?>">
<input class="part" name="value[<?= $id ?>]" type="number" min="1" value="<?= $breakdown[$id]['v']??'' ?>">
</div>
<?php endforeach ?>
</fieldset>
<p class="preview mt-2" aria-live="polite"></p>
<button class="btn primary">Simpan transaksi</button>
<?php if ($edit): ?><a href="?page=expenses">Batal</a><?php endif ?>
</form>
</section><?php endif ?>
</div>