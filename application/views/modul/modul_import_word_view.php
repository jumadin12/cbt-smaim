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
    /* CSS UNTUK LAYAR KONFIRMASI (Agar Bahasa Arab Terdeteksi) */
    #daftar-soal, 
    #daftar-soal table, 
    #daftar-soal td, 
    #daftar-soal p, 
    #daftar-soal span {
        font-family: 'Helvetica Neue', Helvetica, Arial, 'Amiri', sans-serif !important;
        line-height: 1.8;
    }

    /* Memastikan teks yang mengandung karakter Arab otomatis berukuran lebih besar */
    #daftar-soal {
        font-size: 16px;
    }

    /* Mengatur agar tabel konfirmasi tidak berantakan saat ada teks Arab panjang */
    #daftar-soal table {
        width: 100% !important;
    }
</style>

<section class="content-header">
	<h1>
		Mengimport Soal dari Word
		<small>Melakukan Import Soal pilihan ganda berdasarkan modul dan topik</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Import Soal Word</li>
	</ol>
</section>

<section class="content">
    <div class="row" id="box-awal">
		<?php echo form_open($url.'/import','id="form-importsoal"'); ?>
        <div class="col-md-4">
            <div class="box">
                <div class="box-header with-border">
                    <div class="box-title">Pilih Topik</div>
                </div><div class="box-body">
					<div class="form-group">
                        <label>Pilih Topik</label>
						<select name="topik" id="topik" class="form-control input-sm">
							<?php if(!empty($select_topik)){ echo $select_topik; } ?>
                        </select>
					</div>
                </div>
                <div class="box-footer">
                    <p>Pilih terlebih dahulu Topik yang akan digunakan sebelum melakukan import soal</p>
                </div>
            </div>
        </div>
		<div class="col-md-8">
			<div class="box">
                <div class="box-header with-border">
                    <div class="box-title">Import Soal dari Word</div>
					<div class="box-tools pull-right">
						<div class="dropdown pull-right">
							<a href="<?php echo base_url(); ?>public/form/form-soal-ganda.docx">Form Word Soal Pilihan Ganda</a>
    					</div>
    				</div>
                </div><div class="box-body">
					<span id="form-pesan"></span>
                    <div class="form-group">
                        <label>Data Soal sesuai Format Pilihan Ganda</label>
                        <input type="hidden" name="import-soal" id="import-soal" >
                        <textarea class="textarea" id="import_soal" name="import_soal" style="width: 100%; height: 150px; font-size: 13px; line-height: 25px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                        <p class="help-block">
							Paste Tabel pada file Word sesuai format yang telah ditentukan untuk proses import.<br/>
							Jangan sertakan baris kosong dalam format import soal yang akan dicopy, karena akan mengganggu hasil import soal.<br />
							Buat tampilan menjadi Fullscreen untuk mempermudah dalam melakukan paste ke layar.<br>
                            <b>Info Bahasa Arab & LaTeX:</b> Sistem otomatis mendeteksi Font Arab (Amiri). Gunakan <code>\( ... \)</code> untuk LaTeX.
						</p>
					</div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary pull-right" id="import">Import</button>
                </div>
            </div>
        </div>
		</form>
    </div>
	
	<div class="row hide" id="box-konfirmasi">
		<div class="col-md-12">
			<?php echo form_open($url.'/konfirmasi','id="form-konfirmasi"'); ?>
			<div class="box">
                <div class="box-header with-border">
                    <div class="box-title">Konfirmasi Daftar Soal <span id="judul-daftar-soal"></span></div>
                </div><div class="box-body">
					<div class="callout callout-info">
						<h4>Konfirmasi</h4>
						<p>Silahkan cek soal pilihan ganda yang telah dikirim. Jika soal sudah sesuai, silahkan klik tombol Simpan dibawah ini.</p>
						<input type="hidden" name="konfirmasi-import-soal" id="konfirmasi-import-soal" >
						<input type="hidden" name="konfirmasi-topik" id="konfirmasi-topik" >
					</div>
					<span id="form-pesan-konfirmasi"></span>
                    <div id="daftar-soal" style="overflow-y: auto;height: 500px; background: #fff; padding: 15px; border: 1px solid #ddd;">
					    </div>
                </div>
                <div class="box-footer">
					<button type="button" class="btn btn-default" id="batal">Batal</button>
                    <button type="submit" class="btn btn-primary pull-right" id="btn-konfirmasi">Simpan</button>
                </div>
            </div>
			</form>
		</div>
	</div>
</section>

<div class="modal" id="modal-sukses" data-backdrop="static" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Informasi Import Soal</h4>
            </div>
            <div class="modal-body">
                <div class="callout callout-info">
                    <p>
						Import Soal pilihan ganda berhasil.<br />
						Berikut informasi soal yang berhasil di import :<br/>
						Jumlah Soal : <span id="info-jml-soal"></span><br/>
						Jumlah Jawaban : <span id="info-jml-jawaban"></span><br/>
					</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="refresh">OK</button>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal-image" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog" style="width: 950px">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close" type="button" data-dismiss="modal">&times;</button>
                <div id="trx-judul">Insert Image</div>
            </div>
            <div class="modal-body">
                <div class="row-fluid">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-xs-6">
                                <?php echo form_open_multipart($url.'/upload_file','id="form-upload-image" class="form-horizontal"'); ?>
                                    <div class="box">
                                        <div class="box-header with-border">
                                            <div class="box-title">Upload File</div>
                                        </div>
                                        <div class="box-body">
                                            <div class="row-fluid">
                                                <div class="box-body">
                                                    <div id="form-pesan-upload-image"></div>
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">File</label>
                                                        <div class="col-sm-10">
                                                            <input type="hidden" id="image-topik-id" name="image-topik-id" >
                                                            <input type="file" id="image-file" name="image-file" >
                                                            <p class="help-block">File yang didukung adalah jpg, jpeg, png</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" id="image-upload" class="btn btn-primary">Upload File</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-xs-6">
                                    <div class="box hide" id="box-preview" >
                                        <div class="box-body">
                                            <div class="row-fluid">
                                                <div class="box-body" style="height: 132px;">
                                                    <input type="hidden" name="image-isi" id="image-isi">
                                                    <div id="image-preview" style="text-align: center;vertical-align: middle;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" id="btn-image-insert" class="btn btn-primary">Masukkan Gambar</button>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="box">
                                    <div class="box-body" style="max-height: 230px;overflow: auto;">
                                        <table id="table-image" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama File</th>
                                                    <th>Preview</th>
                                                    <th>Tanggal</th>
                                                    <th> </th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script lang="javascript">
    function renderMath() {
        if (typeof MathJax !== 'undefined') {
            MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
        }
    }

    $(function(){
        $('#topik').select2();
		$('#batal').click(function(){ location.reload(); });
		$('#refresh').click(function(){ location.reload(); });

        $('#form-importsoal').submit(function(){
			$('#import-soal').val(CKEDITOR.instances.import_soal.getData());
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/import",
                    type:"POST",
                    data:$('#form-importsoal').serialize(),
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
							$('#konfirmasi-import-soal').val($('#import-soal').val());
							$('#konfirmasi-topik').val($('#topik').val());
                            
                            // Suntikkan hasil ke div daftar-soal
                            $('#daftar-soal').html(obj.soal);
                            
                            // Panggil render ulang agar rumus LaTeX & Font Arab terdeteksi
                            renderMath();

                            $('#box-awal').addClass('hide');
							$('#box-konfirmasi').removeClass('hide');
							$('#judul-daftar-soal').html(" : "+$('#topik option:selected').text());
                        }else{
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html(pesan_err(obj.pesan));
                        }
                    },
                    error: function() { $("#modal-proses").modal('hide'); }
            });
            return false;
        });
		
        $('#form-konfirmasi').submit(function(){
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/konfirmasi",
                    type:"POST",
                    data:$('#form-konfirmasi').serialize(),
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
							$("#info-jml-soal").html(obj.counter_soal);
							$("#info-jml-jawaban").html(obj.counter_jawaban);
							$("#modal-sukses").modal('show');
                        }else{
                            $("#modal-proses").modal('hide');
                            $('#form-pesan-konfirmasi').html(pesan_err(obj.pesan));
                        }
                    }
            });
            return false;
        });

		$('#btn-image-insert').click(function(){
            CKEDITOR.instances.import_soal.insertHtml($('#image-isi').val());
            $("#modal-image").modal("hide");
        });

		$('#form-upload-image').submit(function(){
            $('#image-topik-id').val($('#topik').val());
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/upload_file",
                    type:"POST",
                    data:new FormData(this),
                    mimeType: "multipart/form-data",
                    contentType:false,
                    processData: false,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $('#image-preview').html(obj.image);
                            $('#image-isi').val(obj.image_isi);
                            $('#box-preview').removeClass('hide');
                            $("#modal-proses").modal('hide');
                            $('#table-image').dataTable().fnReloadAjax();
                        }else{
                            $("#modal-proses").modal('hide');
                            $('#form-pesan-upload-image').html(pesan_err(obj.pesan));
                        }
                    }
            });
            return false;
        });
		
		$('#table-image').DataTable({
            "bPaginate": false, "bServerSide": true, "searching": false,
            "sAjaxSource": "<?php echo site_url().'/'.$url; ?>/get_datatable_image/",
            "fnServerParams": function ( aoData ) { aoData.push( { "name": "topik", "value": $('#topik').val()} ); }
        });
		 
		$( document ).ready(function() {
            // Pengaturan Font Arab untuk Editor
            CKEDITOR.addCss('@import url("https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap"); body { font-family: "Helvetica Neue", Helvetica, Arial, "Amiri", sans-serif; font-size: 16px; }');
            CKEDITOR.replace('import_soal');
		});
    });
</script>