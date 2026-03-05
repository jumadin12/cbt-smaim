<section class="content-header">
    <h1>Import User <small>Tambah user via Excel</small></h1>
    <ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/manager"><i class="fa fa-dashboard"></i> Home</a></li>
		<li><a href="<?php echo site_url(); ?>/manager/useratur">User</a></li>
		<li class="active">Import User</li>
	</ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Pilih File Excel</h3>
                </div>
                <div class="box-body">
                    <?php echo form_open_multipart('', 'id="form-import"'); ?>
                        <div id="form-pesan"></div>
                        <div class="form-group">
                            <label>File Excel (.xls / .xlsx)</label>
                            <input type="file" name="userfile" accept=".xls, .xlsx">
                            <p class="help-block">Gunakan format kolom: Username, Password, Nama, Level, Keterangan.</p>
                        </div>
                        <button type="submit" id="btn-import" class="btn btn-primary">Mulai Import</button>
                        <a href="<?php echo site_url(); ?>/manager/useratur" class="btn btn-default">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(function(){
    $('#form-import').submit(function(e){
        e.preventDefault();
        $("#modal-proses").modal('show');
        $.ajax({
            url:"<?php echo site_url(); ?>/manager/useratur/import_proses",
            type:"POST",
            data:new FormData(this),
            processData:false, 
            contentType:false, 
            cache:false,
            success:function(respon){
                var obj = $.parseJSON(respon);
                if(obj.status==1){
                    $("#modal-proses").modal('hide');
                    $('#form-pesan').html(pesan_succ(obj.pesan));
                    setTimeout(function(){ window.location.href = "<?php echo site_url(); ?>/manager/useratur"; }, 2000);
                }else{
                    $("#modal-proses").modal('hide');
                    $('#form-pesan').html(pesan_err(obj.pesan));
                }
            }
        });
        return false;
    });
});
</script>