-- MTKT Digital Portal Fasa 2 / MySQL 8.0 or MariaDB 10.4+ / UTF8MB4
-- Import this file once into a NEW, EMPTY database named mtkt_db.
-- Nothing uses public student/member data. The only login record is an admin username + hash.
-- ZZ: baris CREATE DATABASE / USE dibuang; zz_setup.bat import ke DB zz_kolejtuah.

CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
 locked_until DATETIME NULL,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS settings (
 setting_key VARCHAR(80) NOT NULL PRIMARY KEY,
 setting_value TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS programs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 slug VARCHAR(80) NOT NULL UNIQUE,
 title VARCHAR(180) NOT NULL,
 category VARCHAR(90) NOT NULL,
 date DATE NOT NULL,
 end_date DATE NOT NULL,
 time VARCHAR(100) NOT NULL DEFAULT '',
 venue VARCHAR(200) NOT NULL DEFAULT '',
 poster VARCHAR(255) NOT NULL DEFAULT '',
 summary TEXT NOT NULL,
 description MEDIUMTEXT NOT NULL,
 published TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_program_public (published, date)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS news (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 slug VARCHAR(80) NOT NULL UNIQUE,
 title VARCHAR(180) NOT NULL,
 category VARCHAR(90) NOT NULL,
 date DATE NOT NULL,
 poster VARCHAR(255) NOT NULL DEFAULT '',
 summary TEXT NOT NULL,
 body MEDIUMTEXT NOT NULL,
 published TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_news_public (published, date)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS gallery_images (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 category VARCHAR(90) NOT NULL,
 alt_text VARCHAR(255) NOT NULL,
 image_path VARCHAR(255) NOT NULL DEFAULT '',
 sort_order INT NOT NULL DEFAULT 0,
 published TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS directory_links (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 icon VARCHAR(40) NOT NULL DEFAULT 'globe',
 category VARCHAR(90) NOT NULL,
 name VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 href VARCHAR(500) NOT NULL,
 external TINYINT(1) NOT NULL DEFAULT 0,
 sort_order INT NOT NULL DEFAULT 0,
 published TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS faqs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 question VARCHAR(255) NOT NULL,
 answer TEXT NOT NULL,
 sort_order INT NOT NULL DEFAULT 0,
 published TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS org_roles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_name VARCHAR(120) NOT NULL,
 role_group VARCHAR(90) NOT NULL DEFAULT 'PORTFOLIO',
 description VARCHAR(255) NOT NULL DEFAULT '',
 sort_order INT NOT NULL DEFAULT 0,
 published TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Public text lives in settings, editable using Admin > Tetapan.
INSERT INTO settings(setting_key,setting_value) VALUES
('site_name','Majlis Tertinggi Kolej Tuah'),
('site_short_name','MTKT'),
('site_tagline','Satu Kolej. Satu Komuniti. Satu Aspirasi.'),
('site_email',''),
('site_instagram',''),
('site_tiktok',''),
('announcement_text',''),
('hero_line_one','Membina'),
('hero_highlight','Legasi.'),
('hero_line_two','Menggerak'),
('hero_outline','Aspirasi.'),
('hero_description','Portal informasi umum tentang kepimpinan, program dan berita Kolej Tuah.'),
('about_intro','MTKT merupakan platform kepimpinan mahasiswa di peringkat kolej kediaman.'),
('about_detail','Portal ini menghimpunkan maklumat umum yang boleh diakses tanpa pendaftaran.'),
('corporate_intro','Memperkasa komuniti kolej melalui kerjasama, kepimpinan dan aktiviti.'),
('corporate_note','Struktur portfolio yang dipaparkan disediakan sebagai kerangka jawatan tanpa nama individu.'),
('vision_title','Komuniti Kolej yang Progresif'),
('vision_body','Menjadi pemangkin kepada komuniti kolej yang bersatu dan berbudaya kepimpinan.'),
('mission_title','Khidmat, Aktiviti & Aspirasi'),
('mission_body','Memperluas akses informasi dan menyokong penyertaan aktiviti yang bermakna.'),
('values_title','Integriti dalam Tindakan'),
('values_body','Amanah, kerjasama, profesionalisme dan semangat kesukarelawanan.'),
('contact_intro','Portal ini tidak menerima atau merekodkan aduan peribadi. Sila gunakan saluran rasmi pengurusan kolej.'),
('footer_description','Portal digital informasi umum Kolej Tuah: program, berita dan aspirasi komuniti.')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Safe default public entries: general directions and generic role titles ONLY.
-- Demo news/program entries below are DRAFT (published=0): not visible to the public.
INSERT INTO directory_links(icon,category,name,description,href,external,sort_order,published) VALUES
('calendar-days','Informasi','Program & Aktiviti','Lihat senarai program yang telah diterbitkan.','program.php',0,10,1),
('newspaper','Informasi','Berita & Hebahan','Ikuti maklumat umum portal.','berita.php',0,20,1),
('images','Media','Galeri','Koleksi grafik dan foto yang diluluskan.','galeri.php',0,30,1),
('book-open','Rujukan','Soalan Lazim','Jawapan kepada pertanyaan umum.','hubungi.php',0,40,1),
('globe','Universiti','Portal UPNM','Laman web Universiti Pertahanan Nasional Malaysia.','https://www.upnm.edu.my/',1,50,1);
INSERT INTO faqs(question,answer,sort_order,published) VALUES
('Perlukah akaun untuk membaca portal?','Tidak. Semua kandungan yang diterbitkan boleh dilihat tanpa pendaftaran.',10,1),
('Di manakah saya boleh melihat program?','Buka menu Program untuk melihat aktiviti yang telah diterbitkan oleh pentadbir.',20,1),
('Adakah portal menyimpan maklumat penghuni?','Tidak. Portal ini tidak menyimpan nombor matrik, butiran ahli atau maklumat aduan penghuni.',30,1),
('Bagaimanakah cara menghantar aduan?','Gunakan saluran rasmi universiti atau pentadbiran kolej yang berasingan daripada portal ini.',40,1);
INSERT INTO org_roles(role_name,role_group,description,sort_order,published) VALUES
('Presiden','KEPIMPINAN UTAMA','Hala tuju dan penyelarasan organisasi',10,1),
('Timbalan Presiden','KEPIMPINAN','Sokongan strategik dan pelaksanaan',20,1),
('Setiausaha','SEKRETARIAT','Pentadbiran dan dokumentasi',30,1),
('Bendahari','KEWANGAN','Penyelarasan kewangan',40,1),
('Exco Kebajikan','PORTFOLIO','Inisiatif maklumat dan kebajikan',50,1),
('Exco Program','PORTFOLIO','Aktiviti dan pelaksanaan program',60,1),
('Exco Multimedia','PORTFOLIO','Hebahan dan identiti digital',70,1);
INSERT INTO programs(slug,title,category,date,end_date,time,venue,poster,summary,description,published) VALUES
('contoh-program-demo','Program Contoh — Draf','Kepimpinan','2027-01-15','2027-01-15','9.00 pagi','Lokasi contoh','assets/img/poster-leadership.svg','Ini hanyalah draf untuk ujian fungsi admin.','Sila ganti semua maklumat dengan butiran program sebenar sebelum menekan Terbit.',0);
INSERT INTO news(slug,title,category,date,poster,summary,body,published) VALUES
('contoh-berita-demo','Berita Contoh — Draf','Makluman','2026-10-24','assets/img/poster-news.svg','Ini ialah artikel draf ujian.','Jangan terbitkan artikel demonstrasi ini sebagai pengumuman rasmi.',0);

-- ZZ: kandungan DEMO tambahan (rekaan) supaya laman awam ada isi semasa pembentangan.
INSERT INTO programs(slug,title,category,date,end_date,time,venue,poster,summary,description,published) VALUES
('demo-kem-kepimpinan','Kem Kepimpinan Siswa (DEMO)','Kepimpinan',DATE_ADD(CURDATE(), INTERVAL 14 DAY),DATE_ADD(CURDATE(), INTERVAL 15 DAY),'8.00 pagi - 5.00 petang','Dewan Utama (contoh)','assets/img/poster-leadership.svg','Program contoh untuk demo sistem.','Kandungan ini rekaan semata-mata untuk tujuan pembentangan sistem.',1),
('demo-hari-sukan','Hari Sukan Kolej (DEMO)','Sukan',DATE_ADD(CURDATE(), INTERVAL 30 DAY),DATE_ADD(CURDATE(), INTERVAL 30 DAY),'7.30 pagi','Padang Kolej (contoh)','assets/img/poster-sports.svg','Acara sukan tahunan (contoh).','Kandungan rekaan untuk demo.',1),
('demo-sesi-dialog','Sesi Dialog Bersama Pengetua (DEMO)','Dialog',DATE_ADD(CURDATE(), INTERVAL 7 DAY),DATE_ADD(CURDATE(), INTERVAL 7 DAY),'9.00 malam','Bilik Seminar (contoh)','assets/img/poster-dialogue.svg','Sesi dialog terbuka (contoh).','Kandungan rekaan untuk demo.',1);
INSERT INTO news(slug,title,category,date,poster,summary,body,published) VALUES
('demo-gotong-royong','Gotong-royong Perdana Berjaya Dilaksanakan (DEMO)','Komuniti',DATE_SUB(CURDATE(), INTERVAL 3 DAY),'assets/img/poster-community.svg','Berita contoh untuk demo.','Artikel ini rekaan semata-mata untuk tujuan pembentangan sistem.',1),
('demo-makluman-asrama','Makluman Penyelenggaraan Asrama (DEMO)','Makluman',DATE_SUB(CURDATE(), INTERVAL 8 DAY),'assets/img/poster-news.svg','Makluman contoh.','Artikel rekaan untuk demo.',1);
