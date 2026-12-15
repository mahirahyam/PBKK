<div class="grid"><section class="panel">
<h2>Grup saya</h2>
<?php foreach ($groups as $g): ?>
<article class="transaction" style="border-left:5px solid <?= esc($g['color'],'attr') ?>;padding-left:16px">
<b><?= esc($g['icon'].' '.$g['name']) ?> <?= $g['archived']?'· Arsip':'' ?></b>
<small><?= $g['people'] ?> anggota · <?= $g['transactions'] ?> transaksi</small>
<div class="line spread"><?= $g['balance']<0?'Utang':($g['balance']>0?'Piutang':'Impas') ?> <?= $money(abs($g['balance'])) ?>
<?php if ($g['id']==$gid) echo '<span class="pill">Aktif</span>'; else $button('switch','Buka',$g['id']); ?></div></article>
<?php endforeach ?>
<h2 class="mt-4">Buat grup</h2><?php $form('create') ?>
<label>Nama grup<input name="name" required maxlength="80" placeholder="Liburan ke Malang"></label><button class="btn primary">Buat grup</button></form>
<hr><h2>Gabung grup</h2><?php $form('join') ?>
<label>Kode undangan<input name="code" required maxlength="12" value="<?= esc(session('invite')??'','attr') ?>"></label><button class="btn primary">Gabung</button></form>
</section>
<?php if ($group): ?><section class="panel">
<h2><?= esc($group['name']) ?></h2>
<?php foreach ($ledger->active as $id=>$name): ?>
<div class="item"><div><?= esc($name) ?> <?= $id==$ledger->me?'(saya)':'' ?> <span class="pill"><?= ucfirst($ledger->roles[$id]) ?></span>
<small>Saldo <?= $money($balances[$id]) ?></small></div>
<?php if ($id!=$ledger->me && $admin && !$ledger->archived): ?>
<details><summary>Kelola</summary><?php $button('transfer','Jadikan Admin',$id); $button('remove','Keluarkan',$id) ?></details>
<?php endif ?></div>
<?php endforeach ?>
<?php if ($admin && !$ledger->archived): ?>
<?php $form('add') ?><label>Email anggota<input name="email" type="email" required maxlength="190"></label>
<button class="btn primary">Tambah anggota</button></form>
<hr><p>Kode undangan</p><strong><?= esc($group['invite_code']) ?></strong>
<div class="line my-3"><button class="btn soft" data-copy="<?= $group['invite_code'] ?>">Salin kode</button>
<button class="btn soft" data-copy="<?= site_url('/').'?page=grup&join='.$group['invite_code'] ?>">Salin tautan</button>
<?php $button('rotate','Ganti kode') ?></div>
<details><summary>Pengaturan grup</summary>
<?php $form('rename') ?><label>Nama grup<input name="name" required maxlength="80" value="<?= esc($group['name'],'attr') ?>"></label><button class="btn soft">Simpan nama</button></form>
<?php $form('theme') ?><label>Ikon<select name="icon"><?php foreach (['🍜','🏠','🏖️','🎓','🛒','🎉'] as $icon): ?><option <?= $group['icon']===$icon?'selected':'' ?>><?= $icon ?></option><?php endforeach ?></select></label>
<label>Warna<input name="color" type="color" style="height:56px" value="<?= esc($group['color'],'attr') ?>"></label>
<button class="btn soft">Simpan tema</button></form>
<?php $button('archive','Arsipkan grup') ?></details>
<?php elseif ($admin): $button('restore','Aktifkan lagi'); elseif (!$ledger->archived): $button('leave','Keluar dari grup'); endif ?>
</section><?php endif ?></div>