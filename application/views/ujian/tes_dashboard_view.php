<div class="container">
    <section class="content-header" style="margin-top: 20px; margin-bottom: 20px;">
    	<h1 style="color: #ffff; font-weight: bold;">
    		SELAMAT DATANG <?php if(!empty($nama)){ echo $nama; } if(!empty($group)){ echo ' | '.$group; } ?>
            <br><small style="color: #ffff; font-size: 16px; margin-top:5px; display:block;">Silahkan pilih tes yang tersedia untuk memulai ujian</small>
        </h1>
	</section>

    <section class="content">
		<div class="callout callout-info" style="border-radius: 15px; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); background-color: #00c0ef !important;">
            <h4><i class="icon fa fa-info"></i> Informasi</h4>
            <p><?php echo (!empty($informasi)) ? $informasi : "Silahkan pilih Tes yang diikuti dari daftar tes yang tersedia dibawah ini."; ?></p>
        </div>
        
        <div class="box box-solid" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important; border: none;">
            <div class="box-header with-border" style="padding: 20px; background: #fff;">
                <h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-list-alt text-purple"></i> Daftar Tes Tersedia</h3>
            </div>
            <div class="box-body" style="padding: 20px;">
                <div class="table-responsive">
                    <table id="table-tes" class="table table-hover" style="width: 100%;">
                        <thead>
                            <tr style="background: #f8f9fa; color: #333;">
                                <th width="5%">No.</th>
                                <th>Nama Tes</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th width="15%">Aksi</th>
                                <th width="5%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            </tbody>
                    </table>   
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // Inisialisasi DataTable Dashboard
        var table = $('#table-tes').DataTable({
            "paging": true,
            "iDisplayLength": 25,
            "bProcessing": true,
            "bServerSide": true, 
            "searching": false,
            "aoColumns": [
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false}
            ],
            "sAjaxSource": "<?php echo site_url().'/'.$url; ?>/get_datatable/",
            "autoWidth": false,
            "responsive": true,
            "language": {
                "sEmptyTable": "Tidak ada tes yang tersedia untuk saat ini"
            }
        });   
    });
</script>