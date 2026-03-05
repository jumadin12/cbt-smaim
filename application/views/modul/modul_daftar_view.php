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

<section class="content-header">
	<h1>
		Daftar Soal
		<small>Daftar soal dan jawaban berdasarkan Modul dan Topik</small>
	</h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary" style="border-radius: 15px;">
                <div class="box-header with-border">
                    <div class="box-title"><i class="fa fa-filter"></i> Pilih Topik</div>
                </div>
                <div class="box-body">
                    <div class="col-xs-3"></div>
                    <div class="col-xs-6 text-center">
                        <div class="form-group">
                            <label>Silahkan pilih topik untuk menampilkan daftar soal</label>
                            <select name="topik" id="topik" class="form-control select2" style="width: 100%;">
                                <?php if(!empty($select_topik)){ echo $select_topik; } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-3"></div>
                </div>
            </div>
        </div>
    </div>
	<div class="row">
        <div class="col-xs-12">
            <div class="box box-solid" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div class="box-header with-border">
                    <div class="box-title">Daftar Soal: <span id="judul-daftar-soal" class="text-blue"></span></div>
                    <div class="box-tools pull-right">
                        <button class="btn btn-default btn-sm" onclick="cetak_soal()"><i class="fa fa-print"></i> Cetak Daftar</button>
                        <button class="btn btn-default btn-sm" onclick="refresh_table()"><i class="fa fa-refresh"></i> Refresh</button>
                    </div>
                </div>
                <div class="box-body">
                    <table id="table-soal" class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-gray">
                                <th width="5%">No.</th>
                                <th width="15%">Tipe Soal</th>
                                <th>Isi Soal & Jawaban</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>                        
                </div>
            </div>
        </div>
    </div>
</section>

<script lang="javascript">
    // Fungsi khusus untuk merender ulang rumus LaTeX
    function renderLaTeX() {
        if (typeof MathJax !== 'undefined') {
            MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
        }
    }

    function refresh_table(){
        $('#table-soal').dataTable().fnReloadAjax();
    }

    function cetak_soal(){
        var topik_id = $('#topik').val();
        if(topik_id){
            window.open('<?php echo site_url(); ?>/manager/modul_daftar/cetak_soal/'+topik_id,'_blank');
        } else {
            alert('Pilih topik terlebih dahulu!');
        }
    }

    function refresh_topik(){
        var judul = $('#topik option:selected').text();
        $('#judul-daftar-soal').html(judul);
    }

    $(function(){
        $('.select2').select2();
        
        $("#topik").change(function(e){
            // Mencegah aksi default browser jika ada
            refresh_topik();
            refresh_table();
        });

        $('#table-soal').DataTable({
            "paging": true,
            "bServerSide": true, 
            "searching": true,
            "aoColumns": [
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false},
                {"bSearchable": false, "bSortable": false}
            ],
            "sAjaxSource": "<?php echo site_url().'/'.$url; ?>/get_datatable/",
            "fnServerParams": function ( aoData ) {
                aoData.push( { "name": "topik", "value": $('#topik').val()} );
            },
            "fnDrawCallback": function( oSettings ) {
                // SETIAP KALI DATA DIMUAT (Pagination/Refresh), panggil Render LaTeX
                renderLaTeX();
            }
        });
		 
		$(document).ready(function() {
			refresh_topik();
		});
    });
</script>