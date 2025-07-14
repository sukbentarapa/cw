<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Sistem Caj Warisan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="author" content="">

<link href="<?php echo base_url(); ?>assets/css/bootstrap.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap-responsive.css">
<link href="<?php echo base_url(); ?>assets/css/flick/jquery-ui-1.10.2.custom.css" rel="stylesheet">

<style type="text/css">
.container {
    margin: 0 auto;
    max-width: 1000px;
}
.navbar-inner {
	min-height: 40px;
	padding-left: 20px;
	padding-right: 20px;
	background-color: #003c54;
	background-image: -moz-linear-gradient(top, #004059, #00374c);
	background-image: -ms-linear-gradient(top, #004059, #00374c);
	background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#004059), to(#00374c));
	background-image: -webkit-linear-gradient(top, #004059, #00374c);
	background-image: -o-linear-gradient(top, #004059, #00374c);
	background-image: linear-gradient(top, #004059, #00374c);
	background-repeat: repeat-x;
	filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#004059', endColorstr='#00374c', GradientType=0);
	-webkit-border-radius: 4px;
	-moz-border-radius: 4px;
	border-radius: 4px;
	-webkit-box-shadow: 0 1px 3px rgba(0,0,0,.25), inset 0 -1px 0 rgba(0,0,0,.1);
	-moz-box-shadow: 0 1px 3px rgba(0,0,0,.25), inset 0 -1px 0 rgba(0,0,0,.1);
	box-shadow: 0 1px 3px rgba(0,0,0,.25), inset 0 -1px 0 rgba(0,0,0,.1);
}
.navbar .nav > li > a {
	float: none;
	padding: 9px 10px 11px;
	line-height: 19px;
	color: #ffffff;
	text-decoration: none;
	text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
}

.navbar .nav > li > a:hover {
	color: blue;
	background-color: #FFFFFF;
	text-decoration: none;
}

.navbar .nav > li > a#main_nav {
	color: blue;
	background-color: #FFFFFF;
	text-decoration: none;
}

</style>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.9.1.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui-1.10.2.custom.js"></script>
<script src="<?php echo base_url(); ?>assets/js/bootstrap.js"></script>
<script type="text/javascript">
$(document).ready(function(){ 

}); 
</script>
</head>
<body>
	<div class="container">
		<div class="row-fluid">
			<div class="span12">
				<img src="<?php echo base_url(); ?>assets/img/melaka.png" alt="" style="height:80px;margin-top:12px;margin-left:8px;float:left">
				<h3 style="margin-top:48px;margin-left:222px;">Selamat Datang ke Sistem Caj Warisan</h3>
			</div>
		</div>
		<div class="row-fluid">
			<div class="navbar">
				<div class="navbar-inner">
					<div class="container">
						<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</a>
									
						<div class="nav-collapse collapse">
							<ul id="menu-main-navigation" class="nav">
								<li class="menu-item"><a <?php if($nav == 1){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/main">Utama</a></li>
								<li class="menu-item"><a <?php if($nav == 2){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/main/tentang">Tentang Caj Warisan</a></li>
								<li class="menu-item"><a <?php if($nav == 3){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/main/hubungi">Hubungi Kami</a></li>
							</ul>
						</div>				
						
					</div>
				</div>
			</div>
		</div>
		<div class="row-fluid">
			<?php $this->load->view($viewpost)?>
		</div>
		<div class="row-fluid">
			<hr>
			<div class="span12">
				<center>Hak Milik Bahagian K-Ekonomi, Jabatan Ketua Menteri Melaka</center>
			</div>
		</div>
	</div>
</body>
</html>