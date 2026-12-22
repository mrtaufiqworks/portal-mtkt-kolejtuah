<?php
require_once __DIR__.'/../includes/auth.php'; require_admin();
$type = is_string($_GET['type'] ?? null)?$_GET['type']:'';
$schema = cms_schema($type);
if (!$schema) { http_response_code(404); exit('Modul tidak sah.'); }
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$record = [];
if ($id) {
    $stmt=db()->prepare('SELECT * FROM '.$type.' WHERE id=?');$stmt->execute([$id]);$record=$stmt->fetch() ?: [];
    if (!$record) {http_response_code(404);exit('Rekod tidak ditemui.');}
}
admin_header(($id?'Edit ':'Tambah ').$schema['label']);
?><div class="tool-row"><p>Semua kandungan yang diterbitkan akan dipaparkan di website awam tanpa hardcode PHP.</p><a href="<?= e(url('admin/content.php?type='.$type)) ?>">← Senarai Rekod</a></div>
<form class="editor" action="<?= e(url('admin/save.php')) ?>" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="type" value="<?= e($type) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>">
<?php foreach($schema['fields'] as $field=>$spec): $v=(string)($record[$field] ?? ($spec['type']==='date'?date('Y-m-d'):($spec['type']==='icon'?'globe':''))); ?>
<div class="editor-field <?= in_array($spec['type'],['textarea','image'],true)?'editor-wide':'' ?>">
<?php if ($spec['type']==='bool'): ?><label class="checkbox-label"><input type="checkbox" name="<?= e($field) ?>" value="1" <?= !empty($record[$field])?'checked':'' ?>> <?= e($spec['label']) ?></label>
<?php elseif ($spec['type']==='textarea'): ?><label for="f-<?= e($field) ?>"><?= e($spec['label']) ?></label><textarea id="f-<?= e($field) ?>" name="<?= e($field) ?>" rows="6" maxlength="<?= (int)$spec['max'] ?>" <?= !empty($spec['required'])?'required':'' ?>><?= e($v) ?></textarea>
<?php elseif ($spec['type']==='image'): ?><label for="f-<?= e($field) ?>"><?= e($spec['label']) ?></label><?php if($v!==''): ?><div class="image-preview"><img src="<?= e(media_url($v)) ?>" alt="Imej semasa"><code><?= e($v) ?></code></div><?php endif; ?><input id="f-<?= e($field) ?>" type="file" name="<?= e($field) ?>" accept="image/jpeg,image/png,image/webp"><small>JPG / PNG / WebP sahaja · Maksimum 3MB · Kosongkan untuk kekalkan gambar semasa. Jika tiada imej, ilustrasi lalai digunakan (bagi Program/Berita).</small>
<?php elseif ($spec['type']==='icon'): ?><label for="f-<?= e($field) ?>"><?= e($spec['label']) ?></label><select id="f-<?= e($field) ?>" name="<?= e($field) ?>"><?php foreach(cms_allowed_icons() as $choice): ?><option value="<?= e($choice) ?>" <?= $v===$choice?'selected':'' ?>><?= e($choice) ?></option><?php endforeach; ?></select>
<?php else: ?><label for="f-<?= e($field) ?>"><?= e($spec['label']) ?></label><input id="f-<?= e($field) ?>" type="<?= $spec['type']==='date'?'date':($spec['type']==='integer'?'number':'text') ?>" name="<?= e($field) ?>" value="<?= e($v) ?>" <?= isset($spec['max'])?'maxlength="'.(int)$spec['max'].'"':'' ?> <?= $spec['type']==='integer'?'step="1"':'' ?> <?= !empty($spec['required'])?'required':'' ?>>
<?php endif; ?></div><?php endforeach; ?>
<div class="editor-wide"><button class="btn-primary" type="submit">Simpan Perubahan</button><a href="<?= e(url('admin/content.php?type='.$type)) ?>">Batal</a></div></form>
<?php admin_footer(); ?>
