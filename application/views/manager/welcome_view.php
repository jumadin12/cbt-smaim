<div class="container">
<section class="content-header" style="margin-top: 30px;">
    <h1 style="color: #ffffff; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
        Selamat Datang
        <small style="color: rgba(255,255,255,0.7);"> di Halaman Login Administrator <?php if(!empty($site_name)){ echo $site_name; } ?></small>
    </h1>
</section>

<section class="content">
    <div class="callout" style="background: rgba(255,255,255,0.1); border-left: 5px solid #ffffff; color: #ffffff; border-radius: 10px;">
        <h4>Informasi</h4>
        <p>
            Selamat datang di Halaman Login Aplikasi SMAIM Computer Based-Test. Silahkan masukkan username dan password operator Anda.
        </p>
    </div>
    
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="box box-default" style="border-radius: 20px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.4); overflow: hidden;">
                <div class="box-header with-border" style="background: #ffffff; padding: 20px; text-align: center;">
                    <h3 class="box-title" style="font-weight: bold; color: #1e3a8a; font-size: 22px;">LOGIN OPERATOR</h3>
                </div>
                
                <?php echo form_open('welcome/login','id="form-login" class="form-horizontal"')?>
                    <div class="box-body" style="padding: 30px;">
						<div id="form-pesan"></div>
						
                        <div class="form-group">
                            <label class="col-sm-4 control-label" style="color: #333;">Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="username" name="username" placeholder="Username" style="border-radius: 10px;" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label" style="color: #333;">Password</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" style="border-radius: 10px;" />
                                <div class="checkbox" style="margin-top: 10px;">
                                    <label style="color: #666; font-size: 13px; cursor: pointer;">
                                        <input type="checkbox" id="tampilkan-password" /> Tampilkan Password
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="box-footer" style="background: #f8f9fa; padding: 20px;">
                        <button type="submit" id="btn-login" class="btn btn-info pull-right" style="background: #1e3a8a !important; border: none; border-radius: 20px; padding: 8px 30px; font-weight: bold;">
                            LOGIN SEKARANG
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
</section>
</div>

<script type="text/javascript">
    $(function () {
        $('#username').focus();   

        // Script untuk Toggle Lihat Password
        $('#tampilkan-password').click(function(){
            if($(this).is(':checked')){
                $('#password').attr('type','text');
            } else {
                $('#password').attr('type','password');
            }
        });
        
        $('#btn-login').click(function(){
            $('#form-login').submit();
        });
        
        $('#form-login').submit(function(){
            $("#modal-proses").modal('show');
            $.ajax({
                url:"<?php echo site_url(); ?>/manager/welcome/login",
                type:"POST",
                data:$('#form-login').serialize(),
                cache: false,
                success:function(respon){
                    var obj = $.parseJSON(respon);
                    if(obj.status==1){
                        window.open("<?php echo site_url(); ?>/manager/dashboard","_self");
                    }else{
                        $('#form-pesan').html(pesan_err(obj.error));
                        $("#modal-proses").modal('hide');
                    }
                }
            });
            return false;
        });    
    });
</script>