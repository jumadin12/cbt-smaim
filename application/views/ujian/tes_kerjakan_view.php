<script type="text/javascript" async
  src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML">
</script>
<script type="text/x-mathjax-config">
  MathJax.Hub.Config({
    showProcessingMessages: false,
    messageStyle: "none",
    tex2jax: {
      inlineMath: [['\\(','\\)'], ['$', '$']], 
      displayMath: [['\\[','\\]'], ['$$', '$$']], 
      processEscapes: true
    }
  });
</script>

<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

<style>
    /* Menggabungkan font standar dengan Amiri sebagai fallback untuk huruf Arab */
    #isi-tes-soal, #isi-tes-soal p, #isi-tes-soal span {
        font-family: 'Helvetica Neue', Helvetica, Arial, 'Amiri', sans-serif;
    }

    /* Class khusus untuk teks Arab jika diperlukan ukuran lebih besar */
    .teks-arab {
        font-family: 'Amiri', serif !important;
        font-size: 24px !important; 
        direction: rtl; 
        text-align: right;
        line-height: 2.0;
    }
</style>

<div class="container">
	<section class="content-header" style="margin-top: 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
        <h1 style="color: #ffffff; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); margin: 0;">
            Tes : <?php if(!empty($tes_name)){ echo $tes_name; } ?>
        </h1>
        
        <div class="zoom-controls" style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 30px; backdrop-filter: blur(5px);">
            <button onclick="zoomnormal()" title="Ukuran Font Normal" style="border: none; background: transparent; color: white; font-size: 18px; margin-right: 10px; cursor: pointer; transition: 0.3s;">
                <i class="fa fa-search-minus"></i>
            </button>
            <span style="color: rgba(255,255,255,0.5);">|</span>
            <button onclick="zoombesar()" title="Perbesar Ukuran Font" style="border: none; background: transparent; color: white; font-size: 22px; margin-left: 10px; cursor: pointer; transition: 0.3s;">
                <i class="fa fa-search-plus"></i>
            </button>
        </div>
    </section>

	<section class="content">
    	<div class="row">
        <?php echo form_open('tes_kerjakan/simpan_jawaban','id="form-kerjakan"')?>
            <input type="hidden" name="tes-id" id="tes-id" value="<?php if(!empty($tes_id)){ echo $tes_id; } ?>">
            <input type="hidden" name="tes-user-id" id="tes-user-id" value="<?php if(!empty($tes_user_id)){ echo $tes_user_id; } ?>">
            <input type="hidden" name="tes-soal-id" id="tes-soal-id" value="<?php if(!empty($tes_soal_id)){ echo $tes_soal_id; } ?>">
            <input type="hidden" name="tes-soal-nomor" id="tes-soal-nomor"  value="<?php if(!empty($tes_soal_nomor)){ echo $tes_soal_nomor; } ?>">
            <input type="hidden" name="tes-soal-jml" id="tes-soal-jml" value="<?php if(!empty($tes_soal_jml)){ echo $tes_soal_jml; } ?>">
            <input type="hidden" name="tes-soal-ragu" id="tes-soal-ragu" value="<?php if(!empty($tes_ragu)){ echo $tes_ragu; } ?>">
            
            <input type="hidden" name="audio-player-status" id="audio-player-status" value="0">
            <input type="hidden" name="audio-player-update" id="audio-player-update" value="0">
    		
            <div class="col-md-8">
                <div class="box box-solid" style="border-radius: 20px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.3); overflow: hidden;">
                    <div class="box-header with-border" style="background: #ffffff; padding: 20px;">
                        <h3 class="box-title" style="font-weight: bold; color: #1e3a8a;">Soal <span id="judul-soal"><?php if(!empty($tes_soal_nomor)){ echo 'ke '.$tes_soal_nomor; } ?></span></h3>
                        <div class="box-tools pull-right">
                            <div class="pull-right">
                                <div id="sisa-waktu" style="background: #1e3a8a; color: #ffffff; padding: 5px 15px; border-radius: 20px; font-weight: bold;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="box-body" style="padding: 30px;">
                        <div id="isi-tes-soal" style="font-size: 15px;">
                            <?php if(!empty($tes_soal)){ echo $tes_soal; } ?>
                        </div>
                    </div>
                    <div class="box-footer" style="background: #f8f9fa; padding: 20px;">
                        <button type="button" class="btn btn-default hide" id="btn-sebelumnya" style="border-radius: 20px; font-weight: bold;">Soal Sebelumnya</button>&nbsp;&nbsp;&nbsp;
                        <div class="btn btn-warning" id="btn-ragu" onclick="ragu()" style="border-radius: 20px; font-weight: bold; color: #333; cursor: pointer;">
                            <input type="checkbox" style="width:15px;height:15px;" name="btn-ragu-checkbox" id="btn-ragu-checkbox" <?php if(!empty($tes_ragu)){ echo "checked"; } ?> /> Ragu-ragu
                        </div>&nbsp;&nbsp;&nbsp;
                        <button type="button" class="btn btn-primary" id="btn-selanjutnya" style="border-radius: 20px; font-weight: bold; background-color: #1e3a8a; border-color: #1e3a8a;">Soal Selanjutnya</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="box box-solid" style="border-radius: 20px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2); overflow: hidden;">
                    <div class="box-header with-border" style="background: #ffffff;">
                        <h3 class="box-title" style="font-weight: bold; color: #1e3a8a;">Navigasi Soal</h3>
                    </div>
                    <div class="box-body" style="padding: 20px;">
                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; color: #666;">
                                <span>Progress Pengerjaan</span>
                                <span id="progress-text" style="font-weight: bold; color: #1e3a8a;">0%</span>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 10px; background-color: #e9ecef; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);">
                                <div id="progress-bar-tes" class="progress-bar progress-bar-striped active" role="progressbar" style="width: 0%; background-color: #1e3a8a; border-radius: 10px;"></div>
                            </div>
                        </div>

                        <?php if(!empty($tes_daftar_soal)){ echo $tes_daftar_soal; } ?>
                        
                        <div style="margin-top: 25px; border-top: 1px dashed #ddd; padding-top: 15px;">
                            <div style="display: flex; justify-content: space-around; text-align: center; font-size: 12px;">
                                <div style="display: flex; flex-direction: column; align-items: center;">
                                    <span style="width: 20px; height: 20px; background: #1e3a8a; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.2); margin-bottom: 5px;"></span>
                                    <span style="color: #333;">Dijawab</span>
                                </div>
                                <div style="display: flex; flex-direction: column; align-items: center;">
                                    <span style="width: 20px; height: 20px; background: #f39c12; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.2); margin-bottom: 5px;"></span>
                                    <span style="color: #333;">Ragu-ragu</span>
                                </div>
                                <div style="display: flex; flex-direction: column; align-items: center;">
                                    <span style="width: 20px; height: 20px; background: #fff; border: 1px solid #ccc; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 5px;"></span>
                                    <span style="color: #333;">Kosong</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button class="btn btn-default pull-right" id="btn-hentikan" style="border-radius: 20px; font-weight: bold; width: 100%; transition: 0.3s;">Hentikan Tes</button>
                    </div>
                </div>
            </div>
        </form>
    	</div>
    </section>

    <div class="modal" id="modal-peringatan-kosong" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="background-color: #f39c12; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                    <button class="close" type="button" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
                    <div style="font-weight: bold; font-size: 18px;"><i class="fa fa-warning"></i> PERINGATAN!</div>
                </div>
                <div class="modal-body">
                    <div class="row-fluid">
                        <div class="box-body" style="text-align: center; padding: 20px;">
                            <img src="<?php echo base_url(); ?>public/images/warning-icon.png" onerror="this.style.display='none'" style="width: 80px; margin-bottom: 15px;">
                            <h3 style="color: #d35400; font-weight: bold; margin-top: 0;" id="teks-peringatan-kosong"></h3>
                            <p style="font-size: 16px; color: #555; margin-top: 15px;">
                                Sangat disarankan untuk memeriksa kembali dan melengkapi jawaban Anda sebelum mengakhiri tes agar mendapatkan nilai yang maksimal.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; text-align: center; background: #fdfdfd;">
                    <button type="button" class="btn btn-warning" data-dismiss="modal" style="border-radius: 20px; font-weight: bold; padding: 10px 25px; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">Kembali Mengerjakan</button>
                    <button type="button" id="btn-lanjut-hentikan" class="btn btn-default" style="border-radius: 20px; color: #999; margin-left: 10px;">Tetap Hentikan Tes</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" style="max-height: 100%;overflow-y: auto;" id="modal-hentikan" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <?php echo form_open($url.'/hentikan_tes','id="form-hentikan"'); ?>
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="background-color: #1e3a8a; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                    <button class="close" type="button" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
                    <div id="trx-judul" style="font-weight: bold;">Konfirmasi Hentikan Tes</div>
                </div>
                <div class="modal-body" >
                    <div class="row-fluid">
                        <div class="box-body">
                            <div id="form-pesan-hentikan"></div>
                            
                            <div class="callout callout-info" style="border-radius: 10px;">
                                <p>Apakah anda yakin mengakhiri mata uji ini ?<br />Jawaban Tes yang sudah selesai tidak dapat diubah.</p>
                            </div>
                            <div class="form-group">
                                <label>Nama Tes</label>
                                <input type="hidden" name="hentikan-tes-id" id="hentikan-tes-id" >
                                <input type="hidden" name="hentikan-tes-user-id" id="hentikan-tes-user-id" >
                                <input type="text" class="form-control" id="hentikan-tes-nama" name="hentikan-tes-nama" readonly style="border-radius: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Keterangan Soal</label>
                                <input type="text" class="form-control" id="hentikan-dijawab" name="hentikan-dijawab" readonly style="border-radius: 10px;">
                            </div>
                            <div id="form-pesan-hentikan-error"></div>
                            <div class="form-group">
                                <div class="checkbox" style="background: #fff0f0; padding: 10px; border-radius: 10px; border: 1px dashed #ff0000;">
                                    <label style="color: #d9534f; font-weight: bold;">
                                        <input type="checkbox" id="hentikan-centang" name="hentikan-centang" value="1"> Saya menyatakan selesai mengerjakan tes ini.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="box-footer" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;">
					<button type="submit" id="tambah-simpan" class="btn btn-primary" style="background-color: #1e3a8a; border-radius: 20px;">Akhiri & Kumpulkan</button>
					<a href="#" class="btn btn-default" data-dismiss="modal" style="border-radius: 20px;">Batal</a>
				</div>
            </div>
        </div>
    </form>
    </div>
</div>

<script type="text/javascript">
    function renderMath() {
        if (typeof MathJax !== 'undefined') {
            MathJax.Hub.Queue(["Typeset", MathJax.Hub, "isi-tes-soal"]);
        }
    }

    function zoombesar(){ 
        $('#isi-tes-soal').css("font-size", "140%"); 
        $('#isi-tes-soal').css("line-height", "140%");
        renderMath();
    }
    
    function zoomnormal(){ 
        $('#isi-tes-soal').css("font-size", "15px"); 
        $('#isi-tes-soal').css("line-height", "110%");
        renderMath();
    }

    function audio(status){
        var audio_player_update = $('#audio-player-update').val();
        if(status==1){
            if(audio_player_update==0){
                $('#audio-player-update').val('1');
                $.getJSON('<?php echo site_url().'/'.$url; ?>/update_status_audio/'+$('#tes-soal-id').val(), function(data){});
            }
        }
        if($('#audio-player-status').val()==0){
            $('#audio-player-status').val('1');
            $('#audio-player').trigger('play');
            $('#audio-player-judul').html('Pause');
            $('#audio-player-judul-logo').removeClass('fa-play').addClass('fa-pause');
        }else{
            $('#audio-player-status').val('0');
            $('#audio-player').trigger('pause');
            $('#audio-player-judul').html('Play');
            $('#audio-player-judul-logo').removeClass('fa-pause').addClass('fa-play');
        }
    }

    function audio_ended(status){
        if(status==1){
            $('#audio-control').addClass('hide');
        }else{
            $('#audio-player-status').val('0');
            $('#audio-player-judul').html('Play');
            $('#audio-player-judul-logo').removeClass('fa-pause').addClass('fa-play');
        }
    }

    function updateProgress(){
        var total = parseInt($('#tes-soal-jml').val());
        var answered = $('button[id^="btn-soal-"].btn-primary').length;
        var percent = total > 0 ? Math.round((answered / total) * 100) : 0;
        $('#progress-bar-tes').css('width', percent + '%');
        $('#progress-text').html(percent + '% Selesai');
    }

    function soal(tessoal_id){
        $("#modal-proses").modal('show');
        $.ajax({
            url:'<?php echo site_url().'/'.$url; ?>/get_soal_by_tessoal/'+tessoal_id+'/'+$('#tes-user-id').val(),
            type:"POST",
            cache: false,
            timeout: 10000,
            success:function(respon){
                try {
                    var data = $.parseJSON(respon);
                    if(data.data==1){
                        $('#tes-soal-id').val(data.tes_soal_id);
                        $('#tes-soal-nomor').val(data.tes_soal_nomor);
                        $('#isi-tes-soal').html(data.tes_soal);
                        
                        renderMath();

                        $('#audio-player-status').val('0'); 
                        $('#audio-player-update').val('0');

                        $('#tes-soal-ragu').val(data.tes_ragu);
                        $('#judul-soal').html('ke '+data.tes_soal_nomor);

                        if(data.tes_ragu==0){ $('#btn-ragu-checkbox').prop("checked", false); }
                        else{ $('#btn-ragu-checkbox').prop("checked", true); }

                        var jml = parseInt($('#tes-soal-jml').val());
                        if(data.tes_soal_nomor==1){
                            $('#btn-sebelumnya').addClass('hide');
                            $('#btn-selanjutnya').removeClass('hide');
                        }else if(data.tes_soal_nomor==jml){
                            $('#btn-sebelumnya').removeClass('hide');
                            $('#btn-selanjutnya').addClass('hide');
                        }else{
                            $('#btn-sebelumnya').removeClass('hide');
                            $('#btn-selanjutnya').removeClass('hide');
                        }
                    }else if(data.data==2){
                        window.location.reload();
                    }
                } catch(e) { console.log(e); }
                $("#modal-proses").modal('hide');
            },
            error: function(){ $("#modal-proses").modal('hide'); }
        });
    }

    function ragu(){
        $("#modal-proses").modal('show');
        $.ajax({
            url:'<?php echo site_url().'/'.$url; ?>/get_tes_soal_by_tessoal/'+$('#tes-soal-id').val(),
            type:"POST",
            cache: false,
            timeout: 10000,
            success:function(respon){
                var data = $.parseJSON(respon);
                if(data.data==1){
                    var ragu = ($('#tes-soal-ragu').val()==0) ? 1 : 0;
                    $.ajax({
                            url:'<?php echo site_url().'/'.$url; ?>/update_tes_soal_ragu/'+$('#tes-soal-id').val()+'/'+ragu,
                            type:"POST",
                            cache: false,
                            timeout: 5000,
                            success:function(respon){
                                var data = $.parseJSON(respon);
                                if(data.data==1){ notify_success('Jawaban Ragu-ragu berhasil diubah'); }
                            }
                    });
                    if(data.tessoal_dikerjakan==1){
                        if(ragu==1){
                            $('#btn-soal-'+$('#tes-soal-nomor').val()).removeClass('btn-primary').addClass('btn-warning');
                            $('#btn-ragu-checkbox').prop("checked", true);
                            $('#tes-soal-ragu').val(1);
                        }else{
                            $('#btn-soal-'+$('#tes-soal-nomor').val()).removeClass('btn-warning').addClass('btn-primary');
                            $('#btn-ragu-checkbox').prop("checked", false);
                            $('#tes-soal-ragu').val(0);
                        }
                    }else{
                        if(ragu==1){
                            $('#btn-soal-'+$('#tes-soal-nomor').val()).removeClass('btn-default').addClass('btn-warning');
                            $('#btn-ragu-checkbox').prop("checked", true);
                            $('#tes-soal-ragu').val(1);
                        }else{
                            $('#btn-soal-'+$('#tes-soal-nomor').val()).removeClass('btn-warning').addClass('btn-default');
                            $('#btn-ragu-checkbox').prop("checked", false);
                            $('#tes-soal-ragu').val(0);
                        }
                    }
                    updateProgress(); 
                }
                $("#modal-proses").modal('hide');
            }
        });
    }

    function jawab(){ $('#form-kerjakan').submit(); }
    
    function hentikan_tes(){
        // Cegah klik jika tombol dalam keadaan disabled
        if ($('#btn-hentikan').is(':disabled')) {
            return false;
        }

        $("#modal-proses").modal('show');
        $('#hentikan-centang').prop("checked", false);
        $('#form-pesan-hentikan-error').html(''); 
        
        $.getJSON('<?php echo site_url().'/'.$url; ?>/get_tes_info/'+$('#tes-id').val(), function(data){
            if(data.data==1){
                $('#hentikan-tes-id').val(data.tes_id);
                $('#hentikan-tes-user-id').val(data.tes_user_id);
                $('#hentikan-tes-nama').val(data.tes_nama);
                $('#hentikan-dijawab').val(data.tes_dijawab+" dijawab. "+data.tes_blum_dijawab+" belum dijawab.");
                
                $("#modal-proses").modal('hide');

                // Cek apakah ada soal kosong untuk memicu Modal Peringatan
                if(parseInt(data.tes_blum_dijawab) > 0) {
                    $('#teks-peringatan-kosong').html('Anda belum menjawab ' + data.tes_blum_dijawab + ' soal!');
                    // Tampilkan Pop Up Peringatan Pertama
                    $('#modal-peringatan-kosong').modal('show');
                } else {
                    // Jika semua sudah dijawab, langsung ke Konfirmasi Akhir
                    $('#form-pesan-hentikan').html('<div class="alert alert-success" style="margin-bottom: 15px; padding: 10px; font-weight:bold; font-size:14px; border-radius: 10px; color: #3c763d; background-color: #dff0d8; border: 1px solid #d6e9c6;">✅ Luar biasa! Semua soal telah Anda jawab.</div>');
                    $("#modal-hentikan").modal('show');
                }

            }else{ 
                window.location.reload(); 
            }
        });
    }

    function soal_navigasi(navigasi){
        var tes_soal_nomor = parseInt($('#tes-soal-nomor').val());
        var tes_soal_jml = parseInt($('#tes-soal-jml').val());
        var tes_soal_tujuan = tes_soal_nomor+navigasi;
        if((tes_soal_tujuan>=1 && tes_soal_tujuan<=tes_soal_jml)){
            $('#btn-soal-'+tes_soal_tujuan).trigger('click');
        }
    }

    $(function () {
        renderMath();
        updateProgress();

        // Variabel sisa waktu didapatkan langsung dari PHP (Database)
        var sisa_detik = <?php echo (!empty($detik_sisa)) ? $detik_sisa : 0; ?>;
        
        // Panggil fungsi pembaruan waktu satu kali di awal agar tidak ada delay 1 detik
        updateWaktu();

        // Jalankan timer untuk mengupdate sisa waktu setiap 1 detik
        setInterval(function() {
            updateWaktu();
        }, 1000);

        function updateWaktu() {
            var sisa_menit = Math.round(sisa_detik/60);
            $("#sisa-waktu").html("Sisa Waktu : "+sisa_menit+" menit");
            
            // Hentikan Tes hanya aktif di 15 Menit Terakhir (900 detik)
            var batas_detik_aktif = 15 * 60; 
            
            if (sisa_detik > batas_detik_aktif) {
                var tunggu_detik = sisa_detik - batas_detik_aktif;
                var m = Math.floor(tunggu_detik / 60);
                var s = tunggu_detik % 60;
                
                $('#btn-hentikan').prop('disabled', true);
                $('#btn-hentikan').css({'background-color': '#e9ecef', 'cursor': 'not-allowed', 'border': '1px solid #ccc', 'color': '#999'});
                $('#btn-hentikan').html('Hentikan Tes (Aktif dlm ' + m + 'm ' + s + 's)');
            } else {
                $('#btn-hentikan').prop('disabled', false);
                $('#btn-hentikan').css({'background-color': 'transparent', 'cursor': 'pointer', 'border': '1px solid #d9534f', 'color': '#d9534f'});
                $('#btn-hentikan').html('Hentikan Tes');
            }

            sisa_detik = sisa_detik - 1;
            if(sisa_detik < 1){ window.location.reload(); }
        }

        $('#btn-sebelumnya').click(function(e){ e.preventDefault(); soal_navigasi(-1); });
        $('#btn-selanjutnya').click(function(e){ e.preventDefault(); soal_navigasi(1); });
        $('#btn-hentikan').click(function(e){ e.preventDefault(); hentikan_tes(); });

        // Event saat tombol "Tetap Hentikan Tes" di dalam Pop-Up Peringatan diklik
        $('#btn-lanjut-hentikan').click(function(){
            $('#modal-peringatan-kosong').modal('hide');
            $('#form-pesan-hentikan').html('<div class="alert alert-warning" style="margin-bottom: 15px; padding: 10px; font-weight:bold; font-size:14px; border-radius: 10px; color: #8a6d3b; background-color: #fcf8e3; border: 1px solid #faebcc;">⚠ PERHATIAN: Anda yakin mengabaikan soal yang belum dijawab?</div>');
            
            // Beri sedikit jeda agar animasi tutup pop-up pertama selesai sebelum pop-up kedua muncul
            setTimeout(function(){
                $("#modal-hentikan").modal('show');
            }, 400); 
        });

        $(document).on('change', '#isi-tes-soal input[type=radio]', function() {
            var no_soal = $('#tes-soal-nomor').val();
            if($('#tes-soal-ragu').val() == 0){
                $('#btn-soal-' + no_soal).removeClass('btn-default btn-warning').addClass('btn-primary');
            }
            updateProgress(); 
            $.ajax({
                url:"<?php echo site_url().'/'.$url; ?>/simpan_jawaban",
                type:"POST",
                data:$('#form-kerjakan').serialize(),
                cache: false
            });
        });

        $('#form-kerjakan').submit(function(){
            var no_soal = $('#tes-soal-nomor').val();
            var ada_isi_esai = false;
            $('#isi-tes-soal textarea, #isi-tes-soal input[type=text]').each(function(){
                if($.trim($(this).val()).length > 0){ ada_isi_esai = true; }
            });
            if(ada_isi_esai && $('#tes-soal-ragu').val() == 0){
                $('#btn-soal-'+no_soal).removeClass('btn-default btn-warning').addClass('btn-primary');
                updateProgress(); 
            }
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/simpan_jawaban",
                    type:"POST",
                    data:$('#form-kerjakan').serialize(),
                    cache: false,
                    timeout: 10000,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
                            notify_success(obj.pesan);
                            $('#btn-soal-'+obj.nomor_soal).removeClass('btn-default btn-warning').addClass('btn-primary');
                            updateProgress(); 
                        }else if(obj.status==2){ window.location.reload(); }
                        else{
                            $("#modal-proses").modal('hide');
                            notify_error(obj.pesan);
                        }
                    }
            });
            return false;
        });

        $('#form-hentikan').submit(function(e){
            e.preventDefault(); 
            
            if(!$('#hentikan-centang').is(':checked')){
                $('#form-pesan-hentikan-error').html('<div class="alert alert-danger" style="margin-bottom: 10px; padding: 5px; font-weight:bold; font-size:13px;">⚠ Wajib centang "Saya menyatakan selesai" dulu!</div>');
                return false; 
            }

            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/hentikan_tes",
                    type:"POST",
                    data:$('#form-hentikan').serialize(),
                    cache: false,
                    timeout: 10000,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){ 
                            // Bersihkan Storage pelanggaran agar tidak nyangkut untuk tes selanjutnya
                            var key_to_remove = 'pelanggaran_' + $('#tes-user-id').val();
                            localStorage.removeItem(key_to_remove);
                            
                            window.location.reload(); 
                        }
                        else{
                            $("#modal-proses").modal('hide');
                            notify_error(obj.pesan);
                        }
                    }
            });
            return false;
        });

        $('#hentikan-centang').change(function(){
            if($(this).is(':checked')){
                $('#form-pesan-hentikan-error').html('');
            }
        });
    });
</script>

<script type="text/javascript">
    var batas_pelanggaran = 3; 
    var tes_user_id_val = $('#tes-user-id').val(); 
    var storage_key = 'pelanggaran_' + tes_user_id_val; 
    var hitung_pelanggaran = localStorage.getItem(storage_key) ? parseInt(localStorage.getItem(storage_key)) : 0;
    var url_lapor = "<?php echo site_url(); ?>/tes_kerjakan/laporkan_kecurangan"; 
    
    var lastViolationTime = 0; 
    var sedang_peringatan = false; // FITUR BARU: Gembok pencegah peringatan ganda (Double Alert)

    function prosesPelanggaran(pesan_peringatan) {
        // Jika pop-up alert sedang tayang di layar siswa, abaikan deteksi baru agar tidak terjadi loop (Peringatan Ganda)
        if(sedang_peringatan) return; 

        var currentTime = new Date().getTime();
        if (currentTime - lastViolationTime < 2000) { return; }

        sedang_peringatan = true; // Kunci sistem (Aktifkan Gembok)

        // Tutup paksa pop-up konfirmasi jika sedang terbuka
        if($('#modal-peringatan-kosong').hasClass('in')) {
            $('#modal-peringatan-kosong').modal('hide');
        }
        if($('#modal-hentikan').hasClass('in')) {
            $('#modal-hentikan').modal('hide');
        }

        hitung_pelanggaran++;
        localStorage.setItem(storage_key, hitung_pelanggaran);
        
        if (hitung_pelanggaran >= batas_pelanggaran) {
            kunciAkunOtomatis();
        } else {
            // Beri jeda 0.5 detik agar animasi penutupan Pop-Up Bootstrap selesai sempurna sebelum Alert muncul (Mencegah Glitch UI)
            setTimeout(function(){
                alert("PERINGATAN KECURANGAN! (" + hitung_pelanggaran + "/" + batas_pelanggaran + ")\n\n" + pesan_peringatan);
                
                // Setelah siswa menekan tombol "OK" pada alert:
                sedang_peringatan = false; // Buka kembali gembok sistem
                lastViolationTime = new Date().getTime(); // Reset timer pencegah spam
            }, 500); 
        }
    }

    // Mendeteksi jika pindah Tab atau Minimize
    document.addEventListener("visibilitychange", function() {
        if (document.hidden) {
            prosesPelanggaran("Sistem mendeteksi Anda meminimize browser atau berpindah tab ujian!");
        }
    });

    // Mendeteksi jika klik di luar area browser (Layar belah / Aplikasi Melayang)
    window.addEventListener("blur", function() {
        setTimeout(function() {
            if (!document.hidden) {
                var activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : "";

                // Tetap awasi meskipun sedang berada di dalam pop-up
                if (activeTag !== "input" && activeTag !== "textarea") {
                    prosesPelanggaran("Fokus layar hilang! Anda terdeteksi membuka aplikasi lain (Split Screen / Floating App).");
                }
            }
        }, 300);
    });

    function kunciAkunOtomatis() {
        $.ajax({
            url: url_lapor,
            type: "POST",
            data: { tes_user_id: tes_user_id_val },
            success: function(response) {
                alert("AKUN ANDA DIKUNCI OLEH SISTEM KARENA TERDETEKSI MELAKUKAN KECURANGAN BERKALI-KALI!");
                window.location.reload(); 
            },
            error: function() { window.location.reload(); }
        });
    }

    // Mematikan Klik Kanan dan Blok (Select Text)
    document.addEventListener("contextmenu", function(e){ e.preventDefault(); return false; });
    document.body.style.userSelect = "none";
    document.body.style.webkitUserSelect = "none";
</script>