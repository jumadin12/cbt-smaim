<section class="content-header">
	<h1>Data User <small>Pengaturan User</small></h1>
</section>

<section class="content">
	<div class="row">
        <div class="col-xs-12">
            <?php echo form_open($url.'/hapus_pilih','id="form-hapus"'); ?>
                <div class="box">
                    <div class="box-header with-border">
    					<div class="box-title">Daftar User</div>
    					<div class="box-tools pull-right">
                            <a href="<?php echo site_url($url.'/download_template'); ?>" class="btn btn-success btn-sm"><i class="fa fa-download"></i> Template Excel</a>
                            <a href="<?php echo site_url($url.'/import'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-upload"></i> Import User</a>
    						<a href="<?php echo site_url($url.'/index/add'); ?>" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah User</a>
    					</div>
                    </div>
                    <div class="box-body">
                        <div id="form-pesan"></div>
                        <table id="table-user" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">No.</th>
                                    <th width="5%"><input type="checkbox" id="check-all"></th>
                                    <th>Username</th>
                                    <th>Nama</th>
                                    <th>Level</th>
									<th>Keterangan</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>                        
                    </div>
                    <div class="box-footer">
                        <button type="button" id="btn-hapus-pilih" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus yang dipilih</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script lang="javascript">
    $(function(){
        var table = $('#table-user').DataTable({
                  "bProcessing": false, "bServerSide": true, 
                  "sAjaxSource": "<?php echo current_url();?>/get_all_user/",
                  "aoColumns": [null, {"bSortable": false}, null, null, null, null, {"bSortable": false}]
        });

        $('#check-all').click(function(){
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        $('#btn-hapus-pilih').click(function(){
            if(confirm('Hapus user terpilih?')){
                $("#modal-proses").modal('show');
                $.ajax({
                    url:"<?php echo site_url($url.'/hapus_pilih'); ?>",
                    type:"POST",
                    data:$('#form-hapus').serialize(),
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        $("#modal-proses").modal('hide');
                        if(obj.status==1){
                            table.ajax.reload();
                            $('#form-pesan').html(pesan_succ(obj.pesan));
                        }else{
                            alert(obj.pesan);
                        }
                    }
                });
            }
        });
    });
</script>