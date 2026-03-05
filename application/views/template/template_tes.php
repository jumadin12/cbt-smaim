<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title><?php if(!empty($site_name)){ echo $site_name; } ?> | <?php echo $title; ?></title>
    <meta content='width=device-width, initial-scale=0.9, maximum-scale=10, user-scalable=yes' name='viewport' />
    
    <link href="<?php echo base_url(); ?>public/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/adminlte/css/AdminLTE.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/adminlte/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>public/plugins/pnotify/pnotify.custom.min.css" rel="stylesheet" type="text/css" />

    <style type="text/css">
      /* LAYOUT ELEGAN DENGAN GRADASI */
      body.skin-green.layout-top-nav {
        background-color: #1e3a8a !important; 
        background-image:  
          radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
          radial-gradient(circle at 80% 70%, rgba(30, 58, 138, 0.2) 0%, transparent 50%),
          linear-gradient(135deg, #2563eb 0%, #1e3a8a 50%, #172554 100%) !important; 
        background-attachment: fixed !important;
        height: 100vh !important;
      }

      .wrapper, .content-wrapper { background: transparent !important; }
      
      /* NAVBAR PUTIH BERSIH */
      .main-header .navbar { 
        background: #ffffff !important; 
        border: none !important; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important; 
      }
      
      .main-header .navbar-brand b { color: #1e3a8a !important; font-weight: 800; }
      
      /* JAM DIGITAL */
      #timestamp { 
        color: #1e3a8a !important; font-weight: bold; background: #f0f4f8; 
        padding: 6px 15px; border-radius: 25px; border: 2px solid #1e3a8a;
      }
	  
				  /* Styling Dropdown User agar modern */
			.navbar-nav > .user-menu > .dropdown-menu {
				border-top-right-radius: 15px;
				border-top-left-radius: 15px;
				border-bottom-right-radius: 15px;
				border-bottom-left-radius: 15px;
				padding: 0;
			}

			.user-header img {
				width: 80px;
				height: 80px;
			}

			.user-footer .btn {
				transition: all 0.3s ease;
			}

			.user-footer .btn:hover {
				transform: translateY(-2px);
				box-shadow: 0 4px 10px rgba(0,0,0,0.1);
			}

			/* Navigasi saat di hover */
			.navbar-nav > li > a:hover {
				background: rgba(255,255,255,0.1) !important;
			}
    </style>

    <script src="<?php echo base_url(); ?>public/plugins/jQuery/jQuery-2.1.4.min.js"></script>
  </head>
  
  <body class="skin-green layout-top-nav">
    <div class="wrapper">
      <header class="main-header">               
		<nav class="navbar navbar-static-top" style="background: transparent; border: none;">
		  <div class="container">
			<div class="navbar-header">
			  <a href="<?php echo site_url(); ?>/tes_dashboard" class="navbar-brand" style="color: #fff; font-weight: 800; letter-spacing: 1px;">
				<i class="fa fa-graduation-cap"></i> <?php if(!empty($site_name)){ echo $site_name; } ?>
			  </a>
			  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
				<i class="fa fa-bars"></i>
			  </button>
			</div>

			<div class="navbar-custom-menu">
			  <ul class="nav navbar-nav">
				<li>
					<a style="color: #fff; font-weight: bold; font-size: 16px;">
						<i class="fa fa-clock-o"></i> <span id="timestamp">00:00:00</span>
					</a>
				</li>
				
				<li class="dropdown user user-menu">
				  <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: #1e3a8a; font-weight: bold;">
					<img src="<?php echo base_url(); ?>public/images/avatar.png" class="user-image" alt="User Image">
					<span class="hidden-xs"><?php if(!empty($nama)){ echo $nama; } ?></span> <i class="fa fa-caret-down"></i>
				  </a>
				  <ul class="dropdown-menu" style="border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.2); overflow: hidden; width: 280px; margin-top: 10px;">
					<li class="user-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); height: auto; padding: 20px;">
					  <img src="<?php echo base_url(); ?>public/images/avatar.png" class="img-circle" style="border: 3px solid rgba(255,255,255,0.3);" alt="User Image">
					  <p style="color: #fff; margin-top: 10px; font-weight: bold;">
						<?php if(!empty($nama)){ echo $nama; } ?>
						<small style="color: rgba(255,255,255,0.8);"><?php if(!empty($group)){ echo $group; } ?></small>
					  </p>
					</li>
					<li class="user-footer" style="background: #fff; padding: 15px;">
					  <div class="pull-left">
						<a data-toggle="modal" href="#modal-password" class="btn btn-default btn-flat" style="border-radius: 20px; font-weight: bold; border: 1px solid #ddd;">
							<i class="fa fa-lock"></i> Password
						</a>
					  </div>
					  <div class="pull-right">
						<a href="<?php echo site_url(); ?>/welcome/logout" class="btn btn-danger btn-flat" style="border-radius: 20px; font-weight: bold; background: #dc2626; border: none;">
							<i class="fa fa-sign-out"></i> Log out
						</a>
					  </div>
					</li>
				  </ul>
				</li>
			  </ul>
			</div>
		  </div>
		</nav>
      </header>

      <div class="content-wrapper" style="padding-bottom: 50px;">
            <?php if(!empty($content)){ echo $content; } ?>
      </div>

      <footer class="main-footer no-print" style="background: transparent !important; border: none !important;">
        <div class="container text-center">
          <strong style="color: #fff; text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">&copy; 2026 TIM IT SMAIM Source by achmadlutfi.wordpress.com</strong>
        </div>
      </footer>
    </div>

    <div class="modal fade" id="modal-password" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" style="color: #1e3a8a; font-weight: bold;">Ubah Password</h4>
                </div>
                <div class="modal-body">
                    <form id="form-password-user">
                        <div id="pesan-password"></div>
                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" class="form-control" name="password-old" required>
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" class="form-control" name="password-new" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="password-confirm" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" style="background: #1e3a8a; border: none;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url(); ?>public/bootstrap/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>public/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>public/plugins/datatables/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>public/plugins/adminlte/js/app.min.js"></script>
    <script src="<?php echo base_url(); ?>public/plugins/pnotify/pnotify.custom.min.js"></script>

    <script type="text/javascript">
      $(function () {
          // Jam Digital Langsung Jalan
          var serverTime = <?php echo !empty($timestamp) ? $timestamp : time(); ?>;
          function updateClock() {
            serverTime++;
            var date = new Date(serverTime * 1000);
            var hours = ("0" + date.getHours()).slice(-2);
            var minutes = ("0" + date.getMinutes()).slice(-2);
            var seconds = ("0" + date.getSeconds()).slice(-2);
            $("#timestamp").html(hours + ":" + minutes + ":" + seconds);
          }
          updateClock();
          setInterval(updateClock, 1000);

          // AJAX Ganti Password
          $('#form-password-user').submit(function(e){
            e.preventDefault();
            $.ajax({
                url: "<?php echo site_url(); ?>/tes_dashboard/password",
                type: "POST",
                data: $(this).serialize(),
                success: function(respon){
                    var obj = $.parseJSON(respon);
                    if(obj.status == 1){
                        $('#pesan-password').html('<div class="alert alert-success">Password Berhasil Diubah!</div>');
                        setTimeout(function(){ location.reload(); }, 1500);
                    } else {
                        $('#pesan-password').html('<div class="alert alert-danger">'+obj.error+'</div>');
                    }
                }
            });
          });
      });
    </script>
  </body>
</html>