<div class="container">
    <section class="content-header" style="text-align: center; margin-top: 50px;">
    	
	</section>

    <section class="content">
    	<div class="row">
    		<div class="login-box" style="margin-top: 20px;">
    			<div class="login-logo">
        			<b style="color: #ffff;">PESERTA LOGIN</b>
      			</div>
      			<div class="login-box-body" style="border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; padding: 35px; background: rgba(255, 255, 255, 0.95);">
        			<p class="login-box-msg" style="color: #555; font-weight: bold; font-size: 16px;">Silahkan masukkan akun Anda</p>
                    
                <div id="form-pesan"></div>
                
                <?php echo form_open('welcome/login','id="form-login"')?>
          			<div class="form-group has-feedback">
            			<input type="text" id="username" name="username" class="form-control" placeholder="Username" style="border-radius: 10px; height: 45px; border: 1px solid #ddd;"/>
            			<span class="glyphicon glyphicon-user form-control-feedback"></span>
          			</div>
          			<div class="form-group has-feedback">
            			<input type="password" id="password" name="password" class="form-control" placeholder="Password" style="border-radius: 10px; height: 45px; border: 1px solid #ddd;"/>
            			<span class="glyphicon glyphicon-lock form-control-feedback"></span>
          			</div>
          			<div class="row">
            			<div class="col-xs-12">
              				<div class="checkbox icheck">
                				<label>
                  					<input type="checkbox" id="show-password"> <span style="margin-left: 10px; color: #555; font-weight: 600;">Lihat Password</span>
                				</label>
              				</div>
            			</div>
            			<div class="col-xs-12" style="margin-top: 15px;">
              				<button type="submit" class="btn btn-primary btn-block btn-flat" style="border-radius: 25px; height: 50px; font-weight: bold; background: linear-gradient(to right, #667eea, #764ba2) !important; border: none; font-size: 16px;">MASUK SEKARANG</button>
            			</div>
          			</div>
        		</form>
      			</div>
    		</div>
    	</div>
    </section>
</div>
<script type="text/javascript">
    $(function () {
        // Fokus otomatis ke username
        $('#username').focus();   
        
        // Inisialisasi iCheck untuk checkbox
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%'
        });  

        // Perbaikan Fitur Lihat Password
        $('#show-password').on('ifChanged', function(event){
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        });
        
        // Fungsi AJAX Login (Mencegah tampilan {"status":1})
        $('#form-login').submit(function(){
            $("#modal-proses").modal('show');
            $.ajax({
                url:"<?php echo site_url(); ?>/welcome/login",
                type:"POST",
                data:$('#form-login').serialize(),
                cache: false,
                success:function(respon){
                    var obj = $.parseJSON(respon);
                    if(obj.status==1){
                        // Jika berhasil, arahkan ke dashboard
                        window.open("<?php echo site_url(); ?>/tes_dashboard","_self");
                    }else{
                        // Jika gagal, tampilkan pesan error
                        $('#form-pesan').html(pesan_err(obj.error));
                        $("#modal-proses").modal('hide');
                        $('#username').focus();   
                    }
                },
                error: function() {
                    $("#modal-proses").modal('hide');
                    $('#form-pesan').html(pesan_err("Gagal terhubung ke server."));
                }
            });
            return false; // Mencegah browser membuka halaman baru
        });
    });
</script>