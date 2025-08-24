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
<link href="<?php echo base_url(); ?>assets/css/jquery.alerts.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets/css/sweetalert.css" rel="stylesheet">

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
<script src="<?php echo base_url(); ?>assets/js/jquery.alerts.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-barcode.js"></script>
<script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>

<script language="javascript">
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

function printDiv(divID) {
	//Get the HTML of div
	var divElements = document.getElementById(divID).innerHTML;
	//Get the HTML of whole page
	var oldPage = document.body.innerHTML;

	//Reset the page's HTML with div's HTML only
	document.body.innerHTML = 
	  "<html><head><title></title></head><body>" + 
	  divElements + "</body>";

	//Print Page
	window.print();

	//Restore orignal HTML
	document.body.innerHTML = oldPage;
}
</script>
</head>
<body>
	<div class="container">
		<div class="row-fluid">
			<div class="span8">
				<img src="<?php echo base_url(); ?>assets/img/melaka.png" alt="" style="height: 80px;margin-top: 12px;margin-left:8px;float:left">
				<h3 style="margin-top:48px;margin-left:182px;"> Sistem Caj Warisan Negeri Melaka</h3>
			</div>
			<div class="span4">
				<div style="margin-top:65px;float:right;">
					Selamat Datang <?php echo $this->session->userdata('nama_user'); ?>
				</div>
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
							<ul id="menu-main-navigation" class="nav" style="float:left">
								<li class="menu-item"><a <?php if($nav == 1){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/hotel">Utama</a></li>
								<li class="menu-item"><a <?php if($nav == 2){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/hotel/kunci_kutipan_baru">Isytihar Caj Warisan</a></li>
								<li class="menu-item"><a <?php if($nav == 4){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/hotel/senarai_kunci_bil">Cetak Bil Caj Warisan</a></li>
								<li class="menu-item"><a <?php if($nav == 5){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/hotel/profile">Profil</a></li>
								<li class="menu-item"><a <?php if($nav == 6){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/main/logout">Keluar</a></li>
														</ul>
							<div class="nav-collapse collapse" style="float:right">
							<ul id="menu-main-navigation" class="nav">
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 7){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Melakapay<b class="caret"></b></a>
									<ul class="dropdown-menu">
									<li class="menu-item" ><a <?php if($nav == 7){ echo 'id="main_nav"'; } ?> href="https://melakapay.melaka.gov.my" target="_blank">Pautan Melakapay</a></li>										
									<li class="menu-item" style="float:right;margin-right:0%"><a <?php if($nav == 7){ echo 'id="main_nav"'; } ?> href="https://melakapay.melaka.gov.my/portal/user-manual" target="_blank">Panduan Pengguna e-Bayar</a></li>									

								</ul>
								</li>
															</ul>
						</div>				
						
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
				<center>
					© 2014, Dibangunkan oleh <br> Bahagian Teknologi Maklumat dan Komunikasi dengan kerjasama 
					<p>Unit Kerajaan Tempatan dan Pihak Berkuasa Tempatan </p>
					</center>
			</div>
		</div>
	</div>
</body>
</html>