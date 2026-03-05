<section class="content-header" style="margin-bottom: 20px;">
	<h1 style="font-weight: 800; color: #333; text-transform: uppercase; letter-spacing: 1px;">
		Dashboard Operator
        <small style="font-weight: normal; color: #777;">Control Panel & Monitoring System</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/manager" style="color: #1e3a8a;"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Dashboard</li>
	</ol>
</section>

<section class="content">

    <div class="row" style="margin-bottom: 20px;">
        <div class="col-md-6">
            <div class="box box-primary collapsed-box" style="border-radius: 15px; border: 1px solid #ddd; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="box-header with-border">
                    <h3 class="box-title" style="font-size: 14px;"><i class="fa fa-legal"></i> Perjanjian Penggunaan</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
                <div class="box-body" style="font-size: 13px;">
                    <dl>
                        <dd>
                            Dengan menggunakan ZYA CBT, maka anda setuju untuk :
                            <ol>
                                <li>Tidak mengubah Nama Aplikasi Ujian Online <b>ZYA CBT</b> menjadi nama aplikasi lain</li>
                                <li>Tidak mengubah footer yang menunjukkan alamat website Aplikasi Ujian Online ZYA CBT</li>
                                <li>Tidak menjual Aplikasi Ujian Online ZYA CBT</li>
                                <li>Tidak mengambil keuntungan dari Aplikasi Ujian Online ZYA CBT tanpa ijin</li>
                                <li>Tidak menghapus tribute dan Perjanjian Penggunaan</li>
                            </ol>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
             <div class="box box-default collapsed-box" style="border-radius: 15px; border: 1px solid #ddd; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="box-header with-border">
                    <h3 class="box-title" style="font-size: 14px; color: #888;"><i class="fa fa-heart"></i> Tribute</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
                <div class="box-body text-muted" style="font-style: italic;">
                    Teruntuk Putri kami tercinta. Asyfiya Aniqa Putri, 28 Februari 2018 – 1 Maret 2018
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            
            <div class="callout" style="background: linear-gradient(to right, #1e3a8a, #2563eb); color: #fff; border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);">
                <h4 style="font-weight: bold;"><i class="fa fa-info-circle"></i> Sistem Siap Digunakan!</h4>
                <p>Selamat Datang di <b><?php if(!empty($site_name)){ echo $site_name; } ?></b>. Gunakan panel di bawah ini untuk mengakses menu-menu utama secara cepat.</p>
            </div>

			<div class="box box-solid" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; overflow: hidden;">
                <div class="box-header with-border" style="background: #fff; padding: 20px;">
                    <h3 class="box-title" style="font-weight: bold; color: #1e3a8a;"><i class="fa fa-rocket"></i> Akses Cepat Operator</h3>
                </div>
                <div class="box-body" style="padding: 25px;">
                    <div class="row text-center">
                        
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/tes_tambah" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-plus-square" style="font-size: 30px; margin-bottom: 10px; color: #3b82f6;"></i>
                                <br>Buat Tes
                            </a>
                        </div>
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/tes_token" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-key" style="font-size: 30px; margin-bottom: 10px; color: #f59e0b;"></i>
                                <br>Rilis Token
                            </a>
                        </div>
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/peserta_kartu" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-print" style="font-size: 30px; margin-bottom: 10px; color: #10b981;"></i>
                                <br>Cetak Kartu
                            </a>
                        </div>
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/tes_hasil" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-trophy" style="font-size: 30px; margin-bottom: 10px; color: #8b5cf6;"></i>
                                <br>Hasil Ujian
                            </a>
                        </div>

                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/modul_soal" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-file-text-o" style="font-size: 30px; margin-bottom: 10px; color: #1e3a8a;"></i>
                                <br>Buat Soal
                            </a>
                        </div>
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/modul_import_word" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-file-word-o" style="font-size: 30px; margin-bottom: 10px; color: #2563eb;"></i>
                                <br>Import Word
                            </a>
                        </div>
                        <div class="col-xs-6 col-md-3" style="margin-bottom: 15px;">
                            <a href="<?php echo site_url(); ?>/manager/modul_import" class="btn btn-app" style="width: 100%; height: auto; padding: 15px; border-radius: 15px; border: 1px solid #eee; color: #1e3a8a; font-weight: bold;">
                                <i class="fa fa-file-excel-o" style="font-size: 30px; margin-bottom: 10px; color: #10b981;"></i>
                                <br>Import Excel
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-aqua" style="border-radius: 15px; background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%) !important; box-shadow: 0 5px 15px rgba(14, 165, 233, 0.3); margin-bottom: 20px;">
                <div class="inner" style="padding: 20px;">
                    <p style="font-size: 16px; margin-bottom: 5px; color: rgba(255,255,255,0.8);">Waktu Server</p>
                    <h3 id="jam-berjalan" style="font-size: 28px; font-weight: bold; margin: 0;">
                        <?php if(!empty($waktu_server)){ echo $waktu_server; } ?>
                    </h3>
                    <div style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 10px;">
                        <i class="fa fa-globe"></i> Zone: <b><?php if(!empty($timezone)){ echo $timezone; } ?></b>
                    </div>
                </div>
                <div class="icon">
                    <i class="fa fa-clock-o"></i>
                </div>
            </div>

            <div class="box box-solid" style="border-radius: 20px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <div class="box-header with-border" style="padding: 15px 20px;">
                    <h3 class="box-title" style="font-size: 16px; font-weight: bold; color: #555;">Kapasitas System</h3>
                </div>
                <div class="box-body no-padding">
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="#"><i class="fa fa-cloud-upload text-purple"></i> Max Post <span class="pull-right badge bg-purple"><?php if(!empty($post_max_size)){ echo $post_max_size; } ?></span></a></li>
                        <li><a href="#"><i class="fa fa-file text-blue"></i> Max File <span class="pull-right badge bg-blue"><?php if(!empty($upload_max_filesize)){ echo $upload_max_filesize; } ?></span></a></li>
                        <li><a href="#"><i class="fa fa-folder-open text-yellow"></i> Folder Upload <span class="pull-right text-success" style="font-size: 12px; font-weight: bold;"><i class="fa fa-check"></i> Writable</span></a></li>
                    </ul>
                </div>
                <div class="box-footer text-center" style="padding: 15px; color: #888; font-size: 12px;">
                    Path: <?php if(!empty($dir_uploads)){ echo $dir_uploads; } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-solid" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none;">
        <div class="box-header with-border" style="background: #fff; padding: 20px; border-bottom: 1px solid #f0f0f0; border-radius: 20px 20px 0 0;">
            <h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-book text-green"></i> Petunjuk Penggunaan</h3>
        </div>
        <div class="box-body" style="padding: 25px;">
            <div class="row">
                <div class="col-md-4">
                    <h4 style="color: #1e3a8a; font-weight: bold;">Data Modul</h4>
                    <p class="text-muted" style="font-size: 13px;">Kelompok Data Modul digunakan untuk menambah modul, topik, dan soal. Serta digunakan untuk mengatur file dengan memanfaatkan File Manager.</p>
                    <ul class="list-unstyled" style="padding-left: 10px; border-left: 3px solid #eee;">
                        <li><i class="fa fa-angle-right text-blue"></i> Topik & Soal</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Import Soal Word/Excel</li>
                        <li><i class="fa fa-angle-right text-blue"></i> File Manager</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h4 style="color: #1e3a8a; font-weight: bold;">Data Peserta</h4>
                    <p class="text-muted" style="font-size: 13px;">Kelompok Data Peserta digunakan untuk mengatur Peserta, dan Group.</p>
                    <ul class="list-unstyled" style="padding-left: 10px; border-left: 3px solid #eee;">
                        <li><i class="fa fa-angle-right text-blue"></i> Daftar Group & Peserta</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Import Data Peserta</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Cetak Kartu</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Reset Login</li>
                    </ul>
                    <h4 style="color: #1e3a8a; font-weight: bold; margin-top: 15px;">Laporan</h4>
                    <ul class="list-unstyled" style="padding-left: 10px; border-left: 3px solid #eee;">
                        <li><i class="fa fa-angle-right text-blue"></i> Analisis Butir Soal</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Rekap Hasil Tes</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h4 style="color: #1e3a8a; font-weight: bold;">Data Tes</h4>
                    <p class="text-muted" style="font-size: 13px;">Kelompok Data Tes digunakan untuk mengatur Tes, mengevaluasi jawaban essay, dan melihat Hasil tes.</p>
                    <ul class="list-unstyled" style="padding-left: 10px; border-left: 3px solid #eee;">
                        <li><i class="fa fa-angle-right text-blue"></i> Tambah Tes & Daftar Tes</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Evaluasi Tes</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Token & Hasil tes</li>
                    </ul>
                    <h4 style="color: #1e3a8a; font-weight: bold; margin-top: 15px;">Tool</h4>
                    <ul class="list-unstyled" style="padding-left: 10px; border-left: 3px solid #eee;">
                        <li><i class="fa fa-angle-right text-blue"></i> Backup Data</li>
                        <li><i class="fa fa-angle-right text-blue"></i> Export Import Soal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil string waktu dari PHP (misal: "2026-03-02 14:30:00")
        var waktu_awal_str = "<?php echo !empty($waktu_server) ? $waktu_server : date('Y-m-d H:i:s'); ?>";
        
        // Ubah format "-" menjadi "/" agar kompatibel dengan semua browser (terutama Safari & HP Apple)
        var safe_date_str = waktu_awal_str.replace(/-/g, '/');
        
        // Konversi ke dalam hitungan milidetik
        var waktu_server_ms = new Date(safe_date_str).getTime();

        // Jika berhasil terbaca angkanya, jalankan mesin putaran detik
        if (!isNaN(waktu_server_ms)) {
            setInterval(function() {
                waktu_server_ms += 1000; // Tambah 1000 milidetik (1 detik) setiap kali berputar
                var dateObj = new Date(waktu_server_ms);
                
                // Rakit kembali format tanggalnya (YYYY-MM-DD)
                var y = dateObj.getFullYear();
                var mo = (dateObj.getMonth() + 1).toString().padStart(2, '0');
                var d = dateObj.getDate().toString().padStart(2, '0');
                
                // Rakit kembali format jamnya (HH:MM:SS)
                var h = dateObj.getHours().toString().padStart(2, '0');
                var m = dateObj.getMinutes().toString().padStart(2, '0');
                var s = dateObj.getSeconds().toString().padStart(2, '0');

                // Cetak format akhirnya ke dalam kotak biru di layar
                document.getElementById("jam-berjalan").innerHTML = y + "-" + mo + "-" + d + " " + h + ":" + m + ":" + s;
            }, 1000);
        }
    });
</script>