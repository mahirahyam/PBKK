<?php
$manage=$admin && !$ledger->archived;
$editing=$manage?($categoryRows[(int)($_GET['edit']??0)]??null):null;
?>
<div class="grid">
<section class="panel">
<h2>Daftar kategori · <?= count($categoryRows) ?></h2>
<form class="line mb-3">
<input type="hidden" name="page" value="kategori">
<label class="flex-grow-1 mb-0">Cari kategori<input type="search" name="q" maxlength="80" value="<?= esc($search,'attr') ?>" placeholder="Nama kategori"></label>
<button class="btn soft align-self-end">Cari</button>
<?php if ($search!==''): ?><a href="?page=kategori">Reset</a><?php endif ?>
</form>
<?php foreach ($categoryRows as $id=>$row): ?>
<article class="item category-row" data-category="<?= $id ?>">
<div class="line">
<span class="category-icon" style="background:<?= esc($row['color'],'attr') ?>25;border-bottom:4px solid <?= esc($row['color'],'attr') ?>"><?= $row['icon']==='Tag'?'🏷️':esc($row['icon']) ?></span>
<div><b><?= esc($row['name']) ?></b>
<small><?= $row['uses_count'] ?> transaksi · <?= $money($row['total']) ?></small></div>
</div>
<div class="line">
<?php if ($manage): ?><a href="?page=kategori&edit=<?= $id ?>#categoryForm">Edit</a><?php endif ?>
<?php if ($row['uses_count']): ?>
<a class="btn soft" href="?page=expenses&category=<?= rawurlencode($row['name']) ?>">Lihat transaksi</a>
<?php elseif ($manage): $button('categoryDelete','Hapus',$id); endif ?>
</div></article>
<?php endforeach ?>
<?php if (!$categoryRows): ?><p><?= $search!==''?'Kategori tidak ditemukan.':'Belum ada kategori.' ?></p><?php endif ?>
</section>
<section class="panel" id="categoryForm">
<?php if ($manage): ?>
<h2><?= $editing?'Edit':'Tambah' ?> kategori</h2>
<?php $form($editing?'categoryUpdate':'categoryCreate',$editing['id']??0) ?>
<label>Nama kategori<input name="name" required maxlength="80" placeholder="Misalnya Hiburan" value="<?= esc($editing['name']??'','attr') ?>"></label>
<div class="row">
<label class="col-6">Ikon<select name="icon">
<?php foreach ($ledger::ICONS as $icon): ?>
<option value="<?= esc($icon,'attr') ?>" <?= ($editing['icon']??'Tag')===$icon?'selected':'' ?>><?= $icon==='Tag'?'🏷️':esc($icon) ?></option>
<?php endforeach ?>
</select></label>
<label class="col-6">Warna<input type="color" name="color" style="height:46px;padding:5px" value="<?= esc($editing['color']??'#5542cf','attr') ?>"></label>
</div>
<div class="line"><button class="btn primary"><?= $editing?'Simpan perubahan':'Tambah kategori' ?></button>
<?php if ($editing): ?><a href="?page=kategori">Batal</a><?php endif ?></div>
</form>
<p class="mt-4 mb-0">Hanya kategori tanpa transaksi yang bisa dihapus. Perubahan nama berlaku juga pada riwayat dan laporan.</p>
<?php else: ?>
<h2>Kategori grup</h2>
<p>Gunakan kategori ini saat mencatat pengeluaran. Hanya Admin grup aktif yang dapat mengubah daftar.</p>
<?php endif ?>
</section></div>