<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Sistem Caj Warisan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="author" content="">

<link href="<?php echo base_url(); ?>assets/css/bootstrap.css" rel="stylesheet">

<link href="<?php echo base_url(); ?>assets/css/flick/jquery-ui-1.10.2.custom.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets/css/style.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Droid+Sans:400,700">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Droid+Serif">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Boogaloo">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Economica:700,400italic">
	<!-- end: CSS -->

<style type="text/css">

</style>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.9.1.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui-1.10.2.custom.js"></script>
<script src="<?php echo base_url(); ?>assets/js/bootstrap.js"></script>
<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
<!--[if lt IE 9]>
	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
<script type="text/javascript">
function isNumberKey(evt){
	var unicode = evt.charCode ? evt.charCode : evt.keyCode
	// alert(unicode);
	if(unicode != 8){
		if(unicode != 9){
			if(unicode != 46){
				if(unicode < 48 || unicode > 57){
					// if(unicode != 9
				   return false;
				}
			}
		}
	}
}
</script>
</head>
<body>
	<header>
		<div class="container">

			<div class="row">
				<div class="logo span6">
					<img style="float:left;height:64px;margin-right:21px" src="<?php echo base_url(); ?>assets/img/melaka.png" alt="">
					<div style="font-family:'Rockwell';font-size:38px;color:#70C96D;margin-top:31px;">
						Sistem Caj Warisan
					</div>
				</div>

				<div class="span6">
					<div class="navbar navbar-inverse">
			    		<div class="navbar-inner">
			          		<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
			            		<span class="icon-bar"></span>
			            		<span class="icon-bar"></span>
			            		<span class="icon-bar"></span>
			          		</a>
			          		<div class="nav-collapse collapse">
			            		<ul class="nav">
									<li  <?php if($nav == 1){ echo 'class="active"'; } ?>>
										<a href="<?php echo base_url(); ?>index.php/main">Utama</a>
									</li>
			              			<li  <?php if($nav == 2){ echo 'class="active"'; } ?>>
										<a href="<?php echo base_url(); ?>index.php/main/tentang">Caj Warisan</a>
									</li>
									<li  <?php if($nav == 3){ echo 'class="active"'; } ?>>
										<a href="<?php echo base_url(); ?>index.php/main/hubungi">Hubungi Kami</a>
									</li>
									
			            		</ul>
			          		</div>
			        	</div>
			      	</div>
				</div>	
			</div>
			
		</div>		
	</header>
	
	<?php $this->load->view($viewpost)?>
	
	<div class="wrapper">
		<div class="container">
			<div class="row">
				<div class="span6 offset3">
					<p>
					<center>
					© 2014 - <?= date('Y')?> | Dibangunkan oleh Bahagian Teknologi Maklumat dan Komunikasi dengan kerjasama 
					Unit Kerajaan Tempatan dan Pihak Berkuasa Tempatan (Contoh untuk fazlin)
					</center>
					</p>
				</div>
			</div>
		</div>
	</div>
</body>
</html>