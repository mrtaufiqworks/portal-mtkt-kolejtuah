<?php
require_once __DIR__.'/../includes/auth.php'; require_admin();
$type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$schema = cms_schema($type);
if (!$schema) { http_response_code(404); exit('Modul tidak wujud.'); }
$rows = db()->query('SELECT * FROM '.$type.' ORDER BY id DESC LIMIT 500')->fetchAll();
admin_header('Urus '.$schema['label']);
?><div class="tool-row"><p><?= count($rows) ?> rekod (maksimum 500 dipaparkan). Tanda Terbit untuk memaparkan kepada pelawat.</p><a class="btn-primary" href="<?= e(url('admin/edit.php?type='.$type)) ?>">+ Tambah Rekod</a></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Tajuk / Nama</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
<?php foreach($rows as $record): ?><tr><td>#<?= (int)$record['id'] ?></td><td><strong><?= e((string)$record[$schema['title_field']]) ?></strong></td><td><span class="status <?= (int)$record['published']===1?'status-live':'status-draft' ?>"><?= (int)$record['published']===1?'Diterbitkan':'Draf' ?></span></td><td><div class="table-actions"><a href="<?= e(url('admin/edit.php?type='.$type.'&id='.$record['id'])) ?>">Edit</a><form action="<?= e(url('admin/delete.php')) ?>" method="post" onsubmit="return confirm('Padam rekod ini secara kekal?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="type" value="<?= e($type) ?>"><input type="hidden" name="id" value="<?= (int)$record['id'] ?>"><button class="danger" type="submit">Padam</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">Tiada rekod. Klik Tambah Rekod untuk bermula.</td></tr><?php endif; ?></tbody></table></div>
<?php admin_footer(); ?>
