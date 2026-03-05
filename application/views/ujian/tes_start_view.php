<div class="container">
    <section class="content-header" style="margin-top: 20px; margin-bottom: 10px;">
    	<h1 style="color: #ffff; font-weight: bold; text-shadow: none;">
    		KONFIRMASI TES
            <br><small style="color: #ffff; font-size: 16px; margin-top: 5px; display: block;">Silahkan periksa kembali data tes yang akan diikuti</small>
        </h1>
	</section>

    <section class="content">
        <?php echo form_open($url.'/mulai_tes','id="form-konfirmasi-tes"'); ?>
        <div class="box box-solid" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; overflow: hidden;">
            <div class="box-header with-border" style="padding: 20px; background: #fff;">
                <h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-file-text-o text-purple"></i> Detail Ujian</h3>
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
                            <td style="vertical-align: middle;"><b style="color: #605ca8;"><?php if(!empty($tes_nama)){ echo $tes_nama; } ?></b></td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #666; vertical-align: middle;">Waktu :</td>
                            <td style="vertical-align: middle;"><b><?php if(!empty($tes_waktu)){ echo $tes_waktu; } ?> </b></td>
                        </tr>

                        <?php if(!empty($tes_token)){ ?>
                        <tr>
                            <td style="text-align: right; color: #666; vertical-align: middle; font-weight: bold;">Masukkan Token :</td>
                            <td style="vertical-align: middle;">
                                <input type="text" name="token" id="token" class="form-control" autocomplete="off" placeholder="TOKEN" 
                                       style="width: 200px; height: 45px; font-weight: bold; text-align: center; letter-spacing: 2px; text-transform: uppercase; border-radius: 10px; font-size: 18px; border: 2px solid #ddd;">
                            </td>
                        </tr>
                        <?php } ?>
                        
                    </tbody>
                </table>
                
                <div class="callout callout-warning" style="margin-top: 20px; border-radius: 15px; border: none; background-color: #f39c12 !important; color: white !important;">
                    <h4><i class="icon fa fa-warning"></i> Perhatian!</h4>
                    Waktu ujian akan berjalan otomatis setelah Anda menekan tombol mulai. Pastikan koneksi internet Anda stabil.
                </div>
            </div>

            <div class="box-footer" style="background: #fdfdfd; padding: 20px; border-top: 1px solid #f4f4f4;">
                <button type="submit" id="btn-submit" class="btn btn-primary btn-lg btn-block" style="border-radius: 30px; background: linear-gradient(to right, #605ca8, #a29bfe) !important; border: none; font-weight: bold; height: 50px; box-shadow: 0 4px 15px rgba(96, 92, 168, 0.4);">MULAI UJIAN SEKARANG</button>
            </div>
        </div>
        </form>
    </section>
</div>

<script type="text/javascript">
    $(function () {
        $('#form-konfirmasi-tes').submit(function(e){
            // 1. PENTING: Mencegah refresh halaman agar tidak muncul layar putih JSON
            e.preventDefault();

            // 2. Validasi Token jika elemen token ada di layar
            if ($('#token').length) {
                var token = $('#token').val();
                if(token.trim() === ""){
                    $('#form-pesan').html('<div class="alert alert-danger alert-dismissable">' +
                        '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>' +
                        '<h4><i class="icon fa fa-ban"></i> Error!</h4> Token wajib diisi untuk memulai ujian.</div>');
                    $('#token').focus();
                    return false; 
                }
            }

            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/mulai_tes",
                    type:"POST",
                    data:$('#form-konfirmasi-tes').serialize(),
                    cache: false,
                    timeout: 15000,
                    success:function(respon){
                        try {
                            var obj = $.parseJSON(respon);
                            if(obj.status==1){
                                // Jika sukses, langsung masuk ke soal
                                window.open("<?php echo site_url(); ?>/tes_kerjakan/index/"+obj.tes_id, "_self");
                            }else{
                                // Jika gagal (Token salah atau alasan lain), tampilkan error tanpa pindah halaman
                                $("#modal-proses").modal('hide');
                                $('#form-pesan').html('<div class="alert alert-danger alert-dismissable">' +
                                    '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>' +
                                    '<h4><i class="icon fa fa-ban"></i> Error!</h4> '+obj.pesan+'</div>');
                            }
                        } catch(e) {
                            $("#modal-proses").modal('hide');
                            alert("Terjadi kesalahan format data dari server.");
                        }
                    },
                    error: function(xmlhttprequest, textstatus, message) {
                        $("#modal-proses").modal('hide');
                        $('#form-pesan').html('<div class="alert alert-danger alert-dismissable">' +
                            '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>' +
                            '<h4><i class="icon fa fa-ban"></i> Koneksi Gagal!</h4> Gagal terhubung ke server. Silakan coba lagi.</div>');
                    }
            });
            return false;
        });
    });
</script>