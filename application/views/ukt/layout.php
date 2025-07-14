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
<script src="<?php echo base_url(); ?>assets/js/jquery.number.js"></script>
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
	<div class="container">
		<div class="row-fluid">
			<div class="span9">
				<img src="<?php echo base_url(); ?>assets/img/melaka.png" alt="" style="height: 80px;margin-top: 12px;margin-left:8px;float:left">
				<h3 style="margin-top:48px;margin-left:222px;">Selamat Datang ke Sistem Caj Warisan</h3>
			</div>
			<div class="span3">
				<div style="margin-top:65px;float:right;">
					<a href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_katalaluan">Ubahsuai Katalaluan</a> | 
					<a href="<?php echo base_url(); ?>index.php/main/logout">Keluar</a>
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
								<li class="menu-item"><a <?php if($nav == 1){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt">Utama</a></li>
								<li class="menu-item dropdown">
									<a <?php if($nav == 2){ echo 'id="main_nav"'; } ?> href="#" class="dropdown-toggle" data-toggle="dropdown">Pengguna<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="<?php echo base_url(); ?>index.php/ukt/daftar_pengguna_ukt">Daftar Pengguna UKT</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/daftar_pengguna_pbt">Daftar Pengguna PBT</a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/senarai_pengguna">Senarai Pengguna</a></li>
									</ul>
								</li>
								<!--<li class="menu-item"><a <?php if($nav == 3){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt/upload_csv">Muat Naik Pembayaran</a></li>!-->
								<li class="menu-item"><a <?php if($nav == 7){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt/kunci_resit_kerajaan_negeri">Kemaskini Bayaran 60%</a></li>
																<li class="menu-item"><a <?php if($nav == 4){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt/senarai_resit">Rekod Bayaran 60%</a></li>
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 5){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Laporan<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<!--<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_hotel">Laporan Individual Hotel</a></li>!-->
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_jumlah_kunjungan">Laporan Jumlah Pengunjung</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_hotel_ukt">Laporan Individual Hotel</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_isytihar_hotel">Laporan Isytihar</a></li>										
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_bayaran_hotel">Laporan Kutipan</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_bayaran_pbt">Laporan PBT</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_ringkasan_ukt">Laporan Ringkasan(Post Exco)</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_ringkasan_ukt2">Laporan Ringkasan PBT</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/senarai_cetak_penyata_ukt">Laporan PBT Kunci Bil</a></li>
																	<!--laporan ni salah kne cehck balik jika nak guna
																		<li><a href="<?php echo base_url(); ?>index.php/ukt/laporan_ringkasan">Laporan Ringkasan (Post Exco)</a></li>!-->
									</ul>
								</li>
								<li class="menu-item dropdown">
									<a href="#" <?php if($nav == 6){ echo 'id="main_nav"'; } ?> class="dropdown-toggle" data-toggle="dropdown">Lain-Lain<b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="<?php echo base_url(); ?>index.php/ukt/senarai_jabatan">Senarai Jabatan</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/senarai_kat_jabatan">Senarai Kategori Jabatan</a></li>
										<li class="divider"></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/daftar_jabatan">Daftar Jabatan</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/daftar_kat_jabatan">Daftar Kategori Jabatan</a></li>
										<li><a href="<?php echo base_url(); ?>index.php/ukt/tambah_berita">Tambah Pengumuman</a></li>
									</ul>
								</li>
								<li class="menu-item"><a <?php if($nav == 8){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt/senarai_takwim">Takwim</a></li>
								<li class="menu-item"><a <?php if($nav == 9){ echo 'id="main_nav"'; } ?> href="<?php echo base_url(); ?>index.php/ukt/senarai_hotel_ukt">Senarai Hotel Berlesen</a></li>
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
				<center>
					© 2014, Dibangunkan oleh <br> Bahagian Teknologi Maklumat dan Komunikasi dengan kerjasama 
					<p>Unit Kerajaan Tempatan dan Pihak Berkuasa Tempatan </p>
					</center>
			</div>
		</div>
	</div>
</body>
</html>
