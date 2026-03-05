<div class="container">
	<section class="content-header" style="margin-top: 20px; margin-bottom: 10px;">
    	<h1 style="color: #ffff; font-weight: bold; text-shadow: none;">
    		LANJUTKAN TES
            <br><small style="color: #ffff; font-size: 16px; margin-top: 5px; display: block;">Silahkan periksa kembali data tes yang akan dilanjutkan</small>
        </h1>
	</section>

	<section class="content">
        <?php echo form_open($url.'/lanjutkan_tes','id="form-lanjutkan-tes"'); ?>
        <div class="box box-solid" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; overflow: hidden;">
            <div class="box-header with-border" style="padding: 20px; background: #fff;">
                <h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-refresh text-blue"></i> Konfirmasi Kelanjutan Ujian</h3>
            </div>
            
            <div class="box-body" style="padding: 25px; color: #444;">
                <div id="form-pesan"></div>
                <input type="hidden" name="tes-id" id="tes-id" value="<?php if(!empty($tes_id)){ echo $tes_id; } ?>">
                
                <table class="table table-striped" style="font-size: 16px; border: none;">
                    <tbody>
                        <tr>
                            <td width="45%" style="text-align: right; color: #666; border-top: none; vertical-align: middle;">Nama Peserta :</td>
                            <td style="color: #333; border-top: none; vertical-align: middle;"><b><?php if(!empty($nama)){ echo $nama; } ?></b></td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #666; vertical-align: middle;">Mata Uji :</td>
                            <td style="vertical-align: middle;"><b style="color: #1e3a8a;"><?php if(!empty($tes_nama)){ echo $tes_nama; } ?></b></td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #666; vertical-align: middle;">Deskripsi :</td>
                            <td style="vertical-align: middle; color: #777; font-style: italic; font-size: 14px;"><?php if(!empty($tes_detail)){ echo $tes_detail; } ?></td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #666; vertical-align: middle; font-weight: bold;">Masukkan Token :</td>
                            <td style="vertical-align: middle;">
                                <input type="text" name="token" id="token" class="form-control" autocomplete="off" style="width: 200px; height: 40px; font-size: 20px; font-weight: bold; text-align: center; letter-spacing: 2px; text-transform: uppercase; border-radius: 10px;">
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="callout callout-info" style="margin-top: 20px; border-radius: 15px; border: none; background-color: #3c8dbc !important; color: white !important;">
                    <h4><i class="icon fa fa-info"></i> Informasi</h4>
                    Anda sedang melanjutkan sesi ujian yang belum selesai. Pastikan waktu pengerjaan Anda masih tersedia sebelum menekan tombol di bawah.
                </div>
            </div>

            <div class="box-footer" style="background: #fdfdfd; padding: 20px; border-top: 1px solid #f4f4f4;">
                <button type="submit" id="btn-tambah-simpan" class="btn btn-primary btn-lg btn-block" style="border-radius: 30px; background: linear-gradient(to right, #1e3a8a, #3b82f6) !important; border: none; font-weight: bold; height: 50px;">LANJUTKAN PENGERJAAN</button>
            </div>
        </div>
        </form>
    </section>
</div>

<script type="text/javascript">
    $(function () {
        $('#form-lanjutkan-tes').submit(function(){
            // Validasi sederhana jika token masih kosong
            var token = $('#token').val();
            if(token.trim() === ""){
                $('#form-pesan').html('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h4><i class="icon fa fa-ban"></i> Error!</h4> Token harus diisi untuk melanjutkan.</div>');
                $('#token').focus();
                return false;
            }

            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/lanjutkan_tes",
                    type:"POST",
                    data:$('#form-lanjutkan-tes').serialize(),
                    cache: false,
                    timeout: 10000,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html('');
                            window.location.reload();
                        }else{
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h4><i class="icon fa fa-ban"></i> Error!</h4> '+obj.pesan+'</div>');
                        }
                    },
                    error: function(xmlhttprequest, textstatus, message) {
                        $("#modal-proses").modal('hide');
                        notify_error("Terjadi kesalahan, silakan refresh halaman.");
                        window.location.reload();
                    }
            });
            return false;
        });
    });
</script>