<form class="panel filters mb-4">
<input type="hidden" name="page" value="<?= $page ?>">
<?php foreach (['q'=>'Cari transaksi','from'=>'Mulai','to'=>'Sampai','category'=>'Kategori'] as $key=>$label): ?>
<label><?= $label ?><input type="<?= in_array($key,['from','to'])?'date':'text' ?>" name="<?= $key ?>" <?= $key==='category'?'list="cats"':'' ?> value="<?= esc($filter[$key]??'','attr') ?>"></label>
<?php endforeach ?>
<datalist id="cats">
<?php foreach (array_unique(array_merge($categories,['Kebutuhan kos','Makanan','Belanja','Liburan','Kegiatan kelompok','Transportasi'])) as $cat): ?>
<option value="<?= esc($cat,'attr') ?>"></option>
<?php endforeach ?>
</datalist>
<label>Pembayar<select name="payer"><option value="">Semua</option>
<?php foreach ($members as $id=>$name): ?>
<option value="<?= $id ?>" <?= ($filter['payer']??'')==$id?'selected':'' ?>><?= esc($name) ?></option>
<?php endforeach ?>
</select></label>
<div class="line"><button class="btn primary">Filter</button><a href="?page=<?= $page ?>">Reset</a></div>
</form>