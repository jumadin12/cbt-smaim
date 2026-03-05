<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title><?php if(!empty($site_name)){ echo $site_name; } ?> | <?php echo $title; ?></title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=10, user-scalable=yes' name='viewport'>
    
    <link href="<?php echo base_url(); ?>public/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/adminlte/css/AdminLTE.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/adminlte/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />

    <style type="text/css">
      /* TEMA BRIGHT NAVY (DESAIN BARU) */
      body.skin-green.layout-top-nav {
        background-color: #1e3a8a !important; 
        background-image:  
          radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
          radial-gradient(circle at 80% 70%, rgba(30, 58, 138, 0.2) 0%, transparent 50%),
          linear-gradient(135deg, #2563eb 0%, #1e3a8a 50%, #172554 100%) !important; 
        background-size: 100% 100% !important;
        background-attachment: fixed !important;
        height: 100vh !important;
      }

      .wrapper, .content-wrapper { background: transparent !important; }
      
      /* HEADER & FOOTER */
      .main-header .navbar { 
        background: #ffffff !important; 
        border: none !important; 
        box-shadow: 0 4px 25px rgba(0,0,0,0.4) !important; 
      }
      .main-header .navbar-brand b { color: #1e3a8a !important; font-weight: 800; }
      
      /* JAM DIGITAL */
      #timestamp { 
        color: #1e3a8a !important; font-weight: bold; background: #f0f4f8; 
        padding: 5px 18px; border-radius: 20px; border: 2px solid #1e3a8a; font-size: 16px;
      }

      .main-footer { 
        background: #ffffff !important; color: #333 !important; text-align: center; 
        padding: 15px; box-shadow: 0 -4px 25px rgba(0,0,0,0.4); 
        position: fixed; bottom: 0; width: 100%; z-index: 1000;
      }
      .main-footer a { color: #1e3a8a !important; font-weight: bold; }
    </style>

    <script src="<?php echo base_url(); ?>public/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo base_url(); ?>public/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>public/plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>public/plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>public/plugins/adminlte/js/app.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>public/plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>public/app.js" type="text/javascript"></script>
  </head>
  
  <body class="skin-green layout-top-nav">
    <div class="wrapper">
      <header class="main-header">               
        <nav class="navbar navbar-static-top">
          <div class="container">
            <div class="navbar-header">
              <a href="<?php echo base_url(); ?>" class="navbar-brand"> <b><?php if(!empty($site_name)){ echo $site_name; } ?></b></a>
            </div>
            
            <div class="navbar-custom-menu">
              <ul class="nav navbar-nav">
                <li><a href="#"><span id="timestamp">00:00:00</span></a></li>
                
                <?php if(!empty($nama)){ ?>
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                          <?php 
                            $foto = (empty($user_image)) ? base_url().'public/plugins/adminlte/img/avatar.png' : base_url().'public/uploads/'.$user_image;
                          ?>
                          <img src="<?php echo $foto; ?>" class="user-image" alt="User Image" />
                          <span class="hidden-xs" style="color: #333; font-weight: bold;"><?php echo $nama; ?></span>
                        </a>
                        <ul class="dropdown-menu">
                          <li class="user-header">
                            <img src="<?php echo $foto; ?>" class="img-circle" alt="User Image" />
                            <p>
                              <?php echo $nama; ?>
                              <small><?php if(!empty($group)){ echo $group; } else { echo 'Peserta Ujian'; } ?></small>
                            </p>
                          </li>
                          <li class="user-footer">
                            <div class="pull-left">
                                <a href="javascript:void(0)" onclick="$('#modal-password').modal('show')" class="btn btn-default btn-flat">Password</a>
                            </div>
                            <div class="pull-right">
                                <a href="<?php echo site_url(); ?>/welcome/logout" class="btn btn-danger btn-flat">Log out</a>
                            </div>
                          </li>
                        </ul>
                    </li>
                <?php } ?>
              </ul>
            </div>
          </div>
        </nav>
      </header>

      <div class="content-wrapper" style="padding-bottom: 70px;">
            <?php if(!empty($content)){ echo $content; } ?>
      </div>

      <footer class="main-footer no-print">
        <div class="container">
          <strong>&copy; 2026 TIM IT SMAIM Source by achmadlutfi.wordpress.com</strong> | 
          <?php 
            if($this->uri->segment(1) == 'manager'){
                echo '<a href="'.site_url().'" style="color: #1e3a8a; font-weight: bold;">Login ke Peserta</a>';
            } else {
                echo '<a href="'.site_url().'/manager/" style="color: #1e3a8a; font-weight: bold;">Login ke Operator</a>';
            } 
          ?>
        </div>
      </footer>
    </div>

    <div class="modal fade" id="modal-password" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="background-color: #1e3a8a; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="color: white; opacity: 1;">&times;</button>
                    <h4 class="modal-title" style="font-weight: bold;">Ubah Password</h4>
                </div>
                <div class="modal-body">
                    <form action="<?php echo site_url(); ?>/tes_dashboard/password" method="post" id="form-password">
                        <div class="box-body">
                            <div id="form-pesan-password"></div>
                            <div class="form-group">
                                <label>Password Lama</label>
                                <input type="password" class="form-control" name="password-old" id="password-old" placeholder="Masukkan Password Lama" required style="border-radius: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Password Baru</label>
                                <input type="password" class="form-control" name="password-new" id="password-new" placeholder="Masukkan Password Baru" required style="border-radius: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" name="password-confirm" id="password-confirm" placeholder="Ulangi Password Baru" required style="border-radius: 10px;">
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary" style="background-color: #1e3a8a; border-radius: 20px; width: 100%;">Simpan Password Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
      $(function () {
          // Jam Digital
          var serverTime = <?php if(!empty($timestamp)){ echo $timestamp; } else { echo time(); } ?>;
          setInterval(function() {
            serverTime++;
            var date = new Date(serverTime * 1000);
            var hours = ("0" + date.getHours()).slice(-2);
            var minutes = ("0" + date.getMinutes()).slice(-2);
            var seconds = ("0" + date.getSeconds()).slice(-2);
            $("#timestamp").html(hours + ":" + minutes + ":" + seconds);
          }, 1000);

          // Script Submit Password
          $('#form-password').submit(function(){
            $.ajax({
                url:"<?php echo site_url(); ?>/tes_dashboard/password",
                type:"POST",
                data:$('#form-password').serialize(),
                cache: false,
                success:function(respon){
                    var obj = $.parseJSON(respon);
                    if(obj.status==1){
                        $('#form-pesan-password').html('<div class="alert alert-success" style="border-radius:10px;">Password berhasil diubah!</div>');
                        setTimeout(function() { $('#modal-password').modal('hide'); }, 1500);
                    }else{
                        $('#form-pesan-password').html('<div class="alert alert-danger" style="border-radius:10px;">'+obj.pesan+'</div>');
                    }
                }
            });
            return false;
        });
      });
    </script>
  </body>
</html>