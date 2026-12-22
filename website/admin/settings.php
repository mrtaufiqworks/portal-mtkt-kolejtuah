<?php
require_once __DIR__.'/../includes/auth.php'; require_admin();
$groups = [
    'Identiti'=>[
        'site_name'=>['Nama rasmi portal',120],
        'site_short_name'=>['Nama ringkas',30],
        'site_tagline'=>['Tagline',200],
        'site_email'=>['E-mel rasmi (jika ada)',180],
        'site_instagram'=>['URL Instagram rasmi (HTTPS)',300],
        'site_tiktok'=>['URL TikTok rasmi (HTTPS)',300],
        'announcement_text'=>['Teks makluman Homepage (kosong = sembunyikan)',600]
    ],
    'Homepage'=>[
        'hero_line_one'=>['Headline baris pertama',90],
        'hero_highlight'=>['Headline berwarna merah',90],
        'hero_line_two'=>['Headline baris kedua',90],
        'hero_outline'=>['Headline outline',90],
        'hero_description'=>['Penerangan hero',600],
        'about_intro'=>['Tentang MTKT — perenggan 1',1200],
        'about_detail'=>['Tentang MTKT — perenggan 2',1200]
    ],
    'Korporat'=>[
        'corporate_intro'=>['Pengenalan korporat',1200],
        'corporate_note'=>['Nota carta organisasi',600],
        'vision_title'=>['Tajuk visi',180],
        'vision_body'=>['Penerangan visi',1200],
        'mission_title'=>['Tajuk misi',180],
        'mission_body'=>['Penerangan misi',1200],
        'values_title'=>['Tajuk nilai teras',180],
        'values_body'=>['Penerangan nilai teras',1200]
    ],
    'Hubungi dan Footer'=>[
        'contact_intro'=>['Maklumat hubungi',1200],
        'footer_description'=>['Penerangan footer',600]
    ]
];
if(($_SERVER['REQUEST_METHOD']??'')==='POST'){
    verify_csrf();$errors=[];$updated=[];
    foreach($groups as $fields){foreach($fields as $key=>$item){
        $raw=$_POST[$key]??'';
        if(!is_string($raw)){$errors[]='Nilai '.$key.' tidak sah.';continue;}
        $val=trim($raw);
        if((function_exists('mb_strlen')?mb_strlen($val,'UTF-8'):strlen($val))>$item[1])$errors[]=$item[0].' terlalu panjang.';
        if($key==='site_email' && $val!=='' && !filter_var($val,FILTER_VALIDATE_EMAIL))$errors[]='E-mel tidak sah.';
        if(in_array($key,['site_instagram','site_tiktok'],true) && $val!=='' && (!filter_var($val,FILTER_VALIDATE_URL) || parse_url($val,PHP_URL_SCHEME)!=='https'))$errors[]=$item[0].' mesti URL HTTPS.';
        $updated[$key]=$val;
    }}
    if(!$errors){
        $pdo=db();
        try {
            $pdo->beginTransaction();$stmt=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            foreach($updated as $key=>$val)$stmt->execute([$key,$val]);$pdo->commit();
            flash('Tetapan disimpan. Refresh halaman awam untuk melihat kandungan baharu.');
            admin_go('settings.php');
        }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());$errors[]='Gagal menyimpan settings.';}
    }
    flash(implode(' ', $errors),true);admin_go('settings.php');
}
admin_header('Tetapan Website');
?><p class="admin-intro">Semua teks di bawah disimpan dalam jadual <code>settings</code>. Tiada perubahan manual PHP diperlukan untuk mengemas kini kandungan.</p><form action="<?= e(url('admin/settings.php')) ?>" method="post" class="settings-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<?php foreach($groups as $group=>$fields): ?><section class="settings-group"><h2><?= e($group) ?></h2><div class="settings-grid"><?php foreach($fields as $key=>$spec): ?><label><?= e($spec[0]) ?>
<?php if($spec[1]>=600): ?><textarea name="<?= e($key) ?>" maxlength="<?= $spec[1] ?>" rows="3"><?= e(site_setting($key)) ?></textarea><?php else: ?><input type="text" name="<?= e($key) ?>" value="<?= e(site_setting($key)) ?>" maxlength="<?= $spec[1] ?>"><?php endif; ?>
</label><?php endforeach; ?></div></section><?php endforeach; ?><button class="btn-primary" type="submit">Simpan Semua Tetapan</button></form><?php admin_footer(); ?>
