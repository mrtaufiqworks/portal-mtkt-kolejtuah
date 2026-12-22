<?php
require_once __DIR__.'/../includes/auth.php'; require_admin(); verify_csrf();
$type=is_string($_POST['type']??null)?$_POST['type']:'';
$schema=cms_schema($type);
$id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]) ?: 0;
if (!$schema) {http_response_code(400);exit('Modul tidak sah.');}
$current=[];
if($id){$stmt=db()->prepare('SELECT * FROM '.$type.' WHERE id=?');$stmt->execute([$id]);$current=$stmt->fetch()?:[];if(!$current){http_response_code(404);exit('Rekod tidak wujud.');}}
$values=[];$errors=[];$imageName=$schema['image_field']??null;
foreach($schema['fields'] as $field=>$spec){
    $typeField=$spec['type'];
    if($typeField==='image') { $values[$field]=(string)($current[$field]??''); continue; }
    if($typeField==='bool') {$values[$field]=isset($_POST[$field])?1:0;continue;}
    $raw=$_POST[$field]??'';
    if(!is_string($raw)){ $errors[]=$spec['label'].' tidak sah.';continue; }
    $value=trim($raw);
    if(!empty($spec['required']) && $value===''){$errors[]=$spec['label'].' wajib diisi.';}
    if(isset($spec['max']) && mb_length($value)>$spec['max']) $errors[]=$spec['label'].' terlalu panjang.';
    if($typeField==='integer'){
        if(!preg_match('/^-?\d{1,9}$/',$value===''?'0':$value))$errors[]=$spec['label'].' mesti nombor bulat.';
        $value=(int)($value===''?0:$value);
    }
    if($typeField==='date' && ($d=DateTimeImmutable::createFromFormat('!Y-m-d',$value)) && $d->format('Y-m-d')===$value) {}
    elseif($typeField==='date') $errors[]=$spec['label'].' mesti tarikh sah.';
    if($typeField==='slug' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/',$value))$errors[]='Slug hanya huruf kecil, nombor dan sengkang (tiada ruang).';
    if($typeField==='icon' && !in_array($value,cms_allowed_icons(),true))$errors[]='Ikon tidak dalam senarai yang dibenarkan.';
    if($typeField==='link'){
        $external=isset($_POST['external']);
        if($external){if(!filter_var($value,FILTER_VALIDATE_URL)||parse_url($value,PHP_URL_SCHEME)!=='https')$errors[]='Pautan luaran mesti menggunakan HTTPS.';}
        elseif(!in_array($value,cms_allowed_pages(),true))$errors[]='Pautan dalaman mesti salah satu halaman portal yang dibenarkan.';
    }
    $values[$field]=$value;
}
if($type==='programs' && isset($values['date'],$values['end_date']) && $values['end_date']<$values['date'])$errors[]='Tarikh akhir tidak boleh sebelum tarikh mula.';
if($imageName!==null){
    $file=$_FILES[$imageName]??null;
    if(is_array($file) && $file['error']!==UPLOAD_ERR_NO_FILE){
        if($file['error']!==UPLOAD_ERR_OK || (int)$file['size']>3*1024*1024 || (int)$file['size']<=0){$errors[]='Upload gagal atau fail melebihi 3MB.';}
        elseif(!is_uploaded_file($file['tmp_name'])){$errors[]='Fail upload tidak sah.';}
        else {
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
            $dimensions=@getimagesize($file['tmp_name']);
            if(!$ext||!$dimensions || $dimensions[0]>6000 || $dimensions[1]>6000)$errors[]='Gunakan fail JPG, PNG atau WebP yang sah (maksimum 6000×6000 piksel).';
            else {
                $newName=bin2hex(random_bytes(16)).'.'.$ext;
                $target=__DIR__.'/../uploads/'.$newName;
                if(!move_uploaded_file($file['tmp_name'],$target))$errors[]='Gagal menyimpan imej. Semak kebenaran folder uploads.';
                else {$values[$imageName]='uploads/'.$newName;chmod($target,0644);}
            }
        }
    }
    if(!empty($schema['fields'][$imageName]['required']) && $values[$imageName]==='')$errors[]='Gambar wajib dimuat naik.';
}
if($errors){ flash(implode(' ', $errors),true);admin_go('edit.php?type='.$type.($id?'&id='.$id:'')); }
try {
    $cols=array_keys($values);
    if($id){$pairs=array_map(static fn($col)=>$col.'=?',$cols);$sql='UPDATE '.$type.' SET '.implode(',',$pairs).' WHERE id=?';$params=array_values($values);$params[]=$id;}
    else {$sql='INSERT INTO '.$type.' ('.implode(',',$cols).') VALUES ('.implode(',',array_fill(0,count($cols),'?')).')';$params=array_values($values);}
    $stmt=db()->prepare($sql);$stmt->execute($params);
    flash('Kandungan berjaya disimpan ke MySQL. Status penerbitan menentukan paparan awam.');
    admin_go('content.php?type='.$type);
} catch (PDOException $e){
    error_log('MTKT saving record failed: '.$e->getMessage());
    flash($e->getCode()==='23000'?'Slug sudah digunakan. Pilih slug lain.':'Tidak dapat menyimpan rekod. Semak data dan database.',true);
    admin_go('edit.php?type='.$type.($id?'&id='.$id:''));
}
function mb_length(string $v): int {return function_exists('mb_strlen')?mb_strlen($v,'UTF-8'):strlen($v);}
