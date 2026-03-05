<div class="container">
	<section class="content-header" style="margin-top: 20px; margin-bottom: 20px;">
		<h1 style="color: #ffff; font-weight: bold; text-shadow: none;">
			HASIL TES: <?php if(!empty($user_nama)){ echo strtoupper($user_nama); } ?>
			<br><small style="color: #ffff; font-size: 16px; margin-top: 5px; display: block;">Laporan detail jawaban dan perolehan skor pada mata uji ini</small>
		</h1>
	</section>

	<section class="content">
		<div class="row">
			<div class="col-xs-12">
				<div class="box box-solid" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; overflow: hidden;">
					<div class="box-header with-border" style="padding: 20px; background: #fff;">
						<h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-bar-chart text-purple"></i> Skor & Informasi</h3>
					</div>

					<div class="box-body form-horizontal" style="padding: 25px;">
						<div class="col-md-6">
							<div class="form-group">
								<label class="col-sm-4 control-label" style="color: #777;">Mata Uji</label>
								<div class="col-sm-8">
									<input type="hidden" name="tes-user-id" id="tes-user-id" value="<?php if(!empty($tes_user_id)){ echo $tes_user_id; } ?>">
									<p class="form-control-static" style="font-weight: bold; color: #1e3a8a; font-size: 16px;"><?php if(!empty($tes_nama)){ echo $tes_nama; } ?></p>
								</div>
							</div>
							<div class="form-group" style="margin-bottom: 0;">
								<label class="col-sm-4 control-label" style="color: #777;">Waktu Selesai</label>
								<div class="col-sm-8">
									<p class="form-control-static text-muted"><?php if(!empty($tes_mulai)){ echo $tes_mulai; } ?></p>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="row text-center">
								<div class="col-xs-6">
									<label style="display: block; color: #777; font-weight: normal;">Skor Akhir</label>
									<div style="font-size: 30px; font-weight: 800; color: #1e3a8a; line-height: 1;"><?php if(!empty($nilai)){ echo $nilai; } ?></div>
								</div>
								<div class="col-xs-6" style="border-left: 1px solid #eee;">
									<label style="display: block; color: #777; font-weight: normal;">Benar</label>
									<div style="font-size: 30px; font-weight: 800; color: #27ae60; line-height: 1;"><?php if(!empty($benar)){ echo $benar; } ?></div>
								</div>
							</div>
						</div>
					</div>
					<div class="box-footer" style="background: #fdfdfd; padding: 15px 25px; border-top: 1px solid #eee;">
						<a href="<?php echo site_url().'/tes_dashboard'; ?>" class="btn btn-default btn-flat" style="border-radius: 20px; font-weight: bold;"><i class="fa fa-arrow-left"></i> Kembali ke Dashboard</a>
					</div>
				</div>
			</div>
		</div>

		<div class="row" style="margin-top: 20px;">
			<div class="col-xs-12">
				<div class="box box-solid" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; overflow: hidden;">
					<div class="box-header with-border" style="padding: 20px; background: #fff;">
						<h3 class="box-title" style="font-weight: bold; color: #333;"><i class="fa fa-list-ol text-purple"></i> Analisis Butir Soal</h3>
					</div>

					<div class="box-body" style="padding: 20px;">
						<div class="table-responsive">
							<table id="table-soal" class="table table-hover" style="width: 100%;">
								<thead>
									<tr style="background: #f8f9fa; color: #333;">
										<th width="5%">No.</th>
										<th width="15%">Tipe</th>
										<th>Konten Soal & Jawaban Anda</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="3" class="text-center">Mengambil data analisis...</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<script lang="javascript">
    function refresh_table(){
        $('#table-soal').dataTable().fnReloadAjax();
    }

    $(function(){
        $('#table-soal').DataTable({
            "paging": true,
            "iDisplayLength": 10,
            "bProcessing": true,
            "bServerSide": true, 
            "searching": true,
            "aoColumns": [
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false}
            ],
            "sAjaxSource": "<?php echo site_url().'/'.$url; ?>/get_datatable/",
            "autoWidth": false,
            "fnServerParams": function ( aoData ) {
                aoData.push( { "name": "tes_user_id", "value": $('#tes-user-id').val()} );
            }
        });
    });
</script>