<section class="panel"><h2>Aktivitas terbaru</h2>
<?php foreach ($events as $event): ?>
<div class="item"><span><b><?= esc($members[$event['actor']]??'Anggota') ?></b> <?= esc($event['message']) ?></span><small><?= $event['created_at'] ?></small></div>
<?php endforeach; if (!$events) echo '<p>Aktivitas baru akan muncul di sini.</p>'; ?></section>