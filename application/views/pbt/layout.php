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

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style type="text/css">
.container {
    margin: 0 auto;
    max-width: 1200px;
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

/* Fix Select2 dropdown search input height */
.select2-container .select2-search--dropdown .select2-search__field {
    height: 34px !important; /* Match Bootstrap input height */
    padding: 4px 6px;
    font-size: 14px;
    line-height: 1.42857143;
}


</style>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.9.1.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui-1.10.2.custom.js"></script>
<script src="<?php echo base_url(); ?>assets/js/bootstrap.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-barcode.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.number.js"></script>


<!--sweetalert!-->
<link href="<?php echo base_url(); ?>sweetalert/sweetalert.css" rel="stylesheet">

<script src="<?php echo base_url(); ?>sweetalert/sweetalert.min.js"></script>

<script src="<?php echo base_url(); ?>sweetalert/sweetalert.js"></script>
<!--sweetalert!-->

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
<body>update
	<div class="container">
		<!-- <div class="row-fluid">
			<div class="span9">
				<img src="<?php echo base_url(); ?>assets/img/melaka.png" alt="" style="height: 80px;margin-top: 12px;margin-left:8px;float:left">
				<h3 style="margin-top:48px;margin-left:222px;">Selamat Datang ke Sistem Caj Warisan</h3>
			</div>
			<div class="span3">
				<div style="margin-top:65px;float:right;">
					Hello <?= $_SESSION['nama_user'] ?> <br /> 
					<a href="<?php echo base_url(); ?>index.php/pbt/ubahsuai_katalaluan">Tukar Katalaluan</a> | 
					<a href="<?php echo base_url(); ?>index.php/main/logout">Keluar</a>
				</div>
			</div>
		</div> -->
		<div style="
		background-image: url('<?php echo base_url(); ?>assets/img/header.png');
		background-size: cover;
		background-position: fit;
		padding: 20px;
		color: white;
		
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	">
		<div class="row-fluid">
			
			<div class="span9" style="display: flex; align-items: center;">
				<img src="<?php echo base_url(); ?>assets/img/melaka.png" alt="Logo" style="height: 60px; background: white; padding: 5px; border-radius: 5px;">
				<div style="margin-left: 20px;">
					<!-- <h3 style="margin: 0;">Selamat Datang ke</h3>
					<p style="margin: 0; font-size: 18px;">Sistem Caj Warisan</p> -->
				</div>
			</div>

			
			<div class="span3 text-right" style="text-align: right; margin-top: 10px;">
				<strong>
					Hello <span><?php echo isset($_SESSION['nama_user']) ? htmlspecialchars($_SESSION['nama_user']) : 'Pengguna'; ?></span>
				</strong>
				<p style="font-style: italic;"><?= $_SESSION['nama_jabatan'] ?></p>
				<a href="<?php echo base_url(); ?>index.php/pbt/ubahsuai_katalaluan" style="color: #ffffff; text-decoration: underline; margin-right: 10px;">Tukar Katalaluan</a>
				<a href="<?php echo base_url(); ?>index.php/main/logout" style="color: #ffdddd; text-decoration: underline;">Keluar</a>
				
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
							<ul id="menu-main-navigation" class="nav">
								<li class="menu-item"><a <?php if($nav == 1){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt">Utama</a></li>
								<li class="menu-item"><a <?php if($nav == 8){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/daftar_user">Daftar Hotel</a></li>
								<!--<li class="menu-item"><a <?php if($nav == 2){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/senarai_hotel">Senarai Hotel</a></li>!-->
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 2){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Senarai Hotel<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="<?php echo base_url(); ?>index.php/pbt/senarai_hotel_aktif">Senarai Hotel Aktif</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/senarai_hotel_takaktif">Senarai Hotel Tidak Aktif</a></li>										
									</ul>
								</li>
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 7){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Kunci Bil<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="<?php echo base_url(); ?>index.php/pbt/isytihar_bil">Kunci Bil Mengikut Jadual</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/kemaskini_bil">Kemaskini Kunci Bil</a></li>										
									</ul>
								</li>
								<li class="menu-item"><a <?php if($nav == 3){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/muatnaik">Muat Naik Maklumat Kutipan</a></li>
								<li class="menu-item"><a <?php if($nav == 5){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/cetak_kunci_kn">Penyata Bayaran 60% (ikut Bulan & Tahun Hotel Kunci)</a></li>
								<!--<li class="menu-item"><a <?php if($nav == 20){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/cetak_kunci_kn_rev">Penyata Bayaran 60% (ikut Tarikh Bayaran PBT)</a></li>!-->
								<!--<li class="menu-item"><a <?php if($nav == 6){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/senarai_pembayaran_negeri">Rekod Urusniaga</a></li>-->
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 4){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Laporan<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_hotel">Laporan Individu Hotel</a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_isytihar_hotel">Laporan Istihar Bayaran Hotel</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_bayaran_hotel">Laporan Kutipan Bayaran Hotel</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_isytihar_vs_bayaran_hotel">Laporan Perbezaan Kutipan</a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_ringkasan">Laporan Ringkasan (Post Exco)</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_ringkasan_ukt">Laporan Ringkasan (Post Exco) UKT</a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_ringkasan_pbt">Laporan Terkumpul(Hotel Ke PBT)</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/senarai_cetak_penyata">Laporan Kunci Bil PBT ke UKT</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/senarai_enampuluh">Senarai bayaran 60% ke UKT  </a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/cari_bil_rev">Carian Bil</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/laporan_tunggakan_hotel">Laporan Tunggakan Hotel</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/pbt/senarai_jana_notis">Laporan Notis Tunggakan</a></li>
									</ul>
								</li>
								<li class="menu-item"><a <?php if($nav == 10){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/pbt/pbt_cetak">Cetak Bil</a></li>
							</ul>
						</div>				
						
					</div>
				</div>
			</div>
		</div>
		<div class="row-fluid">
			<?php $this->load->view($viewpost) ?>
		</div>
		<div class="row-fluid">
			<hr>
			<div class="span12">
				<center>
					© 2014 - <?= date('Y')?> | Dibangunkan oleh Bahagian Teknologi Maklumat dan Komunikasi 
					<br />dengan kerjasama Unit Kerajaan Tempatan dan Pihak Berkuasa Tempatan 
					</center>
			</div>
		</div>
	</div>
</body>
</html>
