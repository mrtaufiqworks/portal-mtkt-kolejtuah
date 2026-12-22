<?php
declare(strict_types=1);
// Fixed schema whitelist. Never interpolate user-controlled table or column names.
function cms_types(): array {
    return [
        'programs'=>['label'=>'Program','title_field'=>'title','image_field'=>'poster','fields'=>[
            'title'=>['label'=>'Tajuk program','type'=>'text','max'=>180,'required'=>true],
            'slug'=>['label'=>'Slug URL (huruf kecil, nombor, sengkang)','type'=>'slug','max'=>80,'required'=>true],
            'category'=>['label'=>'Kategori','type'=>'text','max'=>90,'required'=>true],
            'date'=>['label'=>'Tarikh mula','type'=>'date','required'=>true],
            'end_date'=>['label'=>'Tarikh akhir','type'=>'date','required'=>true],
            'time'=>['label'=>'Masa','type'=>'text','max'=>100],
            'venue'=>['label'=>'Lokasi umum (tanpa maklumat peribadi)','type'=>'text','max'=>200],
            'summary'=>['label'=>'Ringkasan','type'=>'textarea','max'=>1500,'required'=>true],
            'description'=>['label'=>'Penerangan lengkap (asing perenggan dengan baris kosong)','type'=>'textarea','max'=>15000,'required'=>true],
            'poster'=>['label'=>'Poster (boleh upload JPG/PNG/WebP)','type'=>'image'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]],
        'news'=>['label'=>'Berita','title_field'=>'title','image_field'=>'poster','fields'=>[
            'title'=>['label'=>'Tajuk artikel','type'=>'text','max'=>180,'required'=>true],
            'slug'=>['label'=>'Slug URL','type'=>'slug','max'=>80,'required'=>true],
            'category'=>['label'=>'Kategori','type'=>'text','max'=>90,'required'=>true],
            'date'=>['label'=>'Tarikh berita','type'=>'date','required'=>true],
            'summary'=>['label'=>'Ringkasan','type'=>'textarea','max'=>1500,'required'=>true],
            'body'=>['label'=>'Kandungan artikel (asing perenggan dengan baris kosong)','type'=>'textarea','max'=>30000,'required'=>true],
            'poster'=>['label'=>'Imej utama','type'=>'image'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]],
        'gallery_images'=>['label'=>'Galeri','title_field'=>'title','image_field'=>'image_path','fields'=>[
            'title'=>['label'=>'Tajuk gambar','type'=>'text','max'=>180,'required'=>true],
            'category'=>['label'=>'Kategori','type'=>'text','max'=>90,'required'=>true],
            'alt_text'=>['label'=>'Huraian alternatif gambar','type'=>'text','max'=>255,'required'=>true],
            'image_path'=>['label'=>'Gambar (wajib untuk rekod baharu)','type'=>'image','required'=>true],
            'sort_order'=>['label'=>'Susunan','type'=>'integer'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]],
        'directory_links'=>['label'=>'Direktori','title_field'=>'name','fields'=>[
            'name'=>['label'=>'Nama pautan','type'=>'text','max'=>150,'required'=>true],
            'category'=>['label'=>'Kategori','type'=>'text','max'=>90,'required'=>true],
            'icon'=>['label'=>'Ikon','type'=>'icon','max'=>40],
            'description'=>['label'=>'Penerangan','type'=>'textarea','max'=>1500,'required'=>true],
            'href'=>['label'=>'URL (https://... atau nama fail dalaman)','type'=>'link','max'=>500,'required'=>true],
            'external'=>['label'=>'Pautan luaran HTTPS','type'=>'bool'],
            'sort_order'=>['label'=>'Susunan','type'=>'integer'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]],
        'faqs'=>['label'=>'FAQ','title_field'=>'question','fields'=>[
            'question'=>['label'=>'Soalan','type'=>'text','max'=>255,'required'=>true],
            'answer'=>['label'=>'Jawapan','type'=>'textarea','max'=>5000,'required'=>true],
            'sort_order'=>['label'=>'Susunan','type'=>'integer'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]],
        'org_roles'=>['label'=>'Jawatan organisasi','title_field'=>'role_name','fields'=>[
            'role_name'=>['label'=>'Nama jawatan (bukan nama ahli)','type'=>'text','max'=>120,'required'=>true],
            'role_group'=>['label'=>'Kumpulan jawatan','type'=>'text','max'=>90,'required'=>true],
            'description'=>['label'=>'Tanggungjawab ringkas','type'=>'text','max'=>255],
            'sort_order'=>['label'=>'Susunan (pertama = jawatan utama)','type'=>'integer'],
            'published'=>['label'=>'Terbit kepada umum','type'=>'bool']
        ]]
    ];
}
function cms_schema(string $type): ?array { return cms_types()[$type] ?? null; }
function cms_allowed_pages(): array {
    return ['index.php','korporat.php','program.php','berita.php','galeri.php','direktori.php','hubungi.php'];
}
function cms_allowed_icons(): array {
    return ['globe','calendar-days','newspaper','images','book-open','landmark','heart-handshake','users','message-circle','shield-check','info','target','award','sparkles','layout-grid'];
}
