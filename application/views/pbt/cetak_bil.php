    <style type="text\css" media="print">
    #myFooter, #myHeader
    {
        display: none;
    }
    </style>
<div class="span10 offset1" style="margin-bottom:12px;">
<input style="float:right" type="button" class="btn" value="Cetak" onclick="javascript:printDiv('print_div')" />
	<?php
	// echo $no_i;
	?>
</div>
<div id="print_div" class="span8 offset2">
	<table class="table table-bordered" style="font-size:11px;">
		<tr>
			<td width='93%'>
				<center>
				<img src="<?php echo base_url(); ?>assets/img/<?php echo $pbt->gambar_jabatan; ?>" style="margin-top:5px;height:60px;margin-bottom: 8px;float:left;margin-left:187px;">
				<div style="width:210px;float:left;margin-top:5px;">
					<b><?php echo $pbt->nama_jabatan; ?></b><br>
					<b><?php echo $pbt->alamat; ?></b>
				</div>
				</center>
			</td>
		</tr>
		<tr>
			<td>
				<center><h5 style="margin:4px;line-height:0px;"><b>BIL CAJ WARISAN NEGERI MELAKA BAGI BULAN  
				<?php // echo $j2->bulan ?> 
				<?php if(isset($j2->bulan) AND $j2->bulan == 1){ echo "JANUARI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 2){ echo "FEBRUARI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 3){ echo "MAC"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 4){ echo "APRIL"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 5){ echo "MEI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 6){ echo "JUN"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 7){ echo "JULAI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 8){ echo "OGOS"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 9){ echo "SEPTEMBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 10){ echo "OKTOBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 11){ echo "NOVEMBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 12){ echo "DISEMBER"; } ?>
				<?php echo $j2->tahun; ?></b></h5>
				</center>
			</td>
		</tr>
		<tr>
			<td>
				<table width='100%'>
					<tr>
						<td width='70%' style="border-left:none;">
							<table style="border-left:none;">
							
								<tr>
									<td width="300px;" style="border-left:none;padding:0px;"><b>Nama Hotel</b></td>
									<td style="border-left:none;padding:0px;">:</td>
									<td style="border-left:none;padding:0px;"><?php echo $pbt->nama_hotel; ?></td>
								</tr>
								<tr>
									<td width="300px;" style="border-left:none;padding:0px;"><b>Alamat Harta (Hotel) : </b></td>
									<td style="border-left:none;padding:0px;">:</td>
									<td style="border-left:none;padding:0px;"><?php echo $pbt->alamat_harta; ?></td>
								</tr>
								<tr>
									<td width="300px;" style="border-left:none;padding:0px;"><b>Nama Pemegang Lesen </b></td>
									<td style="border-left:none;padding:0px;">:</td>
									<td style="border-left:none;padding:0px;"><?php echo $pbt->nama_pemegang; ?></td>
								</tr>
								<tr>
									<td width="300px;" style="border-left:none;padding:0px;"><b>No. Kad Pengenalan / No. Pendaftaran Syarikat </b></td>
									<td style="border-left:none;padding:0px;">:</td>
									<td style="border-left:none;padding:0px;"><?php echo $pbt->noic_nosyarikat; ?></td>
								</tr>
								<tr>
									<td width="300px;" style="border-left:none;padding:0px;"><b>No. Telefon </b></td>
									<td style="border-left:none;padding:0px;">:</td>
									<td style="border-left:none;padding:0px;"><?php echo $pbt->no_telefon; ?></td>
								</tr>
							</table>
						</td>
						<td style="border-left:none;">
							<table width="100%">
								<tr>
									<td style="border-left:none;padding:0px;"><b>No. Bil : </b><?php echo $resit->resit; ?></td>
								</tr>
								<tr>
									<!--<td style="border-left:none;padding:0px;"><b>Tarikh Bil : </b><?php $today = date("Y-m-d"); echo $today; ?></td>!-->
									<td style="border-left:none;padding:0px;"><b>Tarikh Bil : </b><?php $today = date("d-m-Y"); echo $today; ?></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>No. Lesen : </b><?php echo $pbt->no_lesen; ?></td>
								</tr>
								
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<center><h5 style="margin:4px;line-height:10px;"><b>Butiran Caj Warisan</b></h5></center>
			</td>
		</tr>
		<tr>
			<td>
				<table width='100%'>
					<tr>
						<td width="50%" style="border-left:none;">
							<table>
								<tr>
									<td style="border-left:none;padding:0px;"><div style="font-size:14px;"><b>Maklumat Hotel</b></div></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>Nama Hotel : </b><?php echo $pbt->nama_hotel; ?></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>Alamat Harta (Hotel) : </b><?php echo $pbt->alamat_harta; ?></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>No. Bil : </b><?php echo $resit->resit; ?></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>No. Lesen : </b><?php echo $pbt->no_lesen; ?></td>
								</tr>
								
							</table>
						</td>
						<td style="border-left:none;">
							<table>
								<tr>
									<td style="border-left:none;padding:0px;"><div style="font-size:14px;"><b>Butiran Bayaran</b></div></td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>Tarikh Akhir Bayaran : </b>
									<?php
									if($takwim->tarikh_hotel > '0'){
									echo date('d-m-Y', strtotime($takwim->tarikh_hotel));
									}
									?>
									</td>
								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>Bil. Bilik Disewa / Dihuni : </b><?php echo $j2->jumlah_bilik; // $item->bilik_dihuni; ?></td>
									
								<input type="hidden" name="tahun" id="tahun" value="<?php echo $j2->tahun;?>">
									<input type="hidden" name="bulan" id="bulan" value="<?php echo $j2->bulan;?>">
								
								</tr>
								<tr>
									<!-- <td style="border-left:none;padding:0px;"><b>Kadar : RM <?php $pbt->kadar_caj;?> per bilik semalam</b></td> -->
									<td style="border-left:none;padding:0px;"><b>Kadar : RM <?php if ($j2->tahun <= 2024) {echo '2.00';} else if ($j2->tahun > 2024) {echo $pbt->kadar_caj;} ?> per bilik semalam</b></td>

								</tr>
								<tr>
									<td style="border-left:none;padding:0px;"><b>Jumlah Perlu DiBayar : </b>RM 
										<?php 
										$jtotal = 0;
										/////////////////////intaval adalah untuk bundarkan nombor jagi genap////////////
										//$jtotal =  intval($j2->jumlah) - intval($j1->bayaran); //  - intval($j2->jumlah); 
										$jtotal =  ($j2->jumlah) - ($j1->bayaran);  
										
										//echo<input id="jtotal" type="text" name="jtotal" value="'.$jtotal.'";
						
										if($jtotal != 0){ 
											echo number_format($jtotal,2); 
										}else{ 
											echo 0; 
										} ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="font-size:11px;">
			
				<div style="font-size:11px; text-decoration:underline;">Catatan:</div>
				<ul>
					<li> Jumlah Perlu Dibayar merujuk kepada Caj Warisan yang dikenakan dan perlu dibayar 
					oleh pemegang lesen kepada Majlis menurut Undang-Undang Kecil Hotel 2011. </li>
					<li> <p> Rekod bayaran akan mengambil masa 2-3 hari bekerja untuk dikemaskini </p> </li>
				</ul>
			</td>
		</tr>
		<tr>
			<td style="font-size:11px;font-weight:bold;">
				
				<?php
				if($pbt->nama_jabatan == 'Majlis Bandaraya Melaka Bersejarah'){
					echo 'Datuk Bandar ';
				} else {
					echo 'Yang Dipertua ';
				}
				?>
				
				<br>
				<?php echo $pbt->nama_jabatan; ?>
			</td>
		</tr>
		<tr>
			<td style="padding:1px;">
				<center>......................................................................................................
				.............................................................................................................................
				</center>
			</td>
		</tr>
		<tr>
			<td>
				<center><h5 style="margin:4px;line-height:0px;"><b>BIL CAJ WARISAN NEGERI MELAKA BAGI BULAN  
				<?php // echo $j2->bulan ?> 
				<?php if(isset($j2->bulan) AND $j2->bulan == 1){ echo "JANUARI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 2){ echo "FEBRUARI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 3){ echo "MAC"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 4){ echo "APRIL"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 5){ echo "MEI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 6){ echo "JUN"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 7){ echo "JULAI"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 8){ echo "OGOS"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 9){ echo "SEPTEMBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 10){ echo "OKTOBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 11){ echo "NOVEMBER"; } ?>
				<?php if(isset($j2->bulan) AND $j2->bulan == 12){ echo "DISEMBER"; } ?>
				<?php echo $j2->tahun; ?></b></h5>
				</center>
			</td>

		</tr>
		<tr>
			<td>
				<table width='100%'>
					<tr>
						<td colspan=2 style="border:none;padding:2px;">Kegunaan Pejabat</td>
					</tr>
					<tr>
						<td width="40%" style="border:none;">
							<table>
								<tr>
									<td style="border:none;padding:3px;"><div style="font-size:14px;"><b>Maklumat Hotel</b></div></td>
								</tr>
								<tr>
									<td style="border:none;padding:3px;"><b>Nama Hotel : </b><?php echo $pbt->nama_hotel; ?></td>
								</tr>
								<tr>
									<td style="border:none;padding:3px;"><b>Alamat Harta (Hotel) : </b><?php echo $pbt->alamat_harta; ?></td>
								</tr>
								
								<tr>
									<td style="border:none;padding:3px;"><b>No. Lesen : </b><?php echo $pbt->no_lesen; ?></td>
								</tr>
								
							</table>
						</td>
						<td width="40%" style="border:none;">
							<table>
								<tr>
									<td style="border:none;padding:3px;"><div style="font-size:14px;"><b>Butiran Bayaran</b></div></td>
								</tr>
								<tr>
									<td style="border:none;padding:3px;"><b>No. Bil : </b> <?php echo $resit->resit; ?></td>
								</tr>
								<tr>
									<td style="border:none;padding:3px;"><b>Tarikh Akhir Bayaran : </b> 
									<?php
									if($takwim->tarikh_hotel > '0'){
									echo date('d-m-Y', strtotime($takwim->tarikh_hotel));
									}
									?>									</td>
								
								</tr>
								<tr>
									<td style="border:none;padding:3px;"><b>
<!--
aktifkan balik code ni jika nak guna code dak zahar gabung code pecah 60/40
<input type="hidden" name="barcode_txt" id="barcode_txt" value="<?php echo $resit->resit; echo $pbt->kod_hasil_jabatan; echo $pbt->kod_hasil; ?>">!-->

	<input type="hidden" name="barcode_txt" id="barcode_txt" value="<?php echo $resit->resit;?>">
									Kod Hasil <?php echo $pbt->kod_hasil; ?>:
									</b> RM <?php $hasil = $item->jumlah * 100/100; echo $hasil;; ?></td>
								</tr>
								<!--<tr>
									<td style="border:none;padding:3px;"><b>
									<?php echo $pbt->kod_amanah_jabatan; ?> / <?php echo $pbt->kod_amanah; ?>
									</b> RM <?php $hasil = $item->jumlah * 40/100; echo $hasil;; ?></td>
								</tr>!-->
								<tr>
									<td style="border:none;padding:0px;"><b>Jumlah Kutipan : </b>RM <?php echo number_format($item->jumlah,2); ?></td>
								</tr>

								<tr>
									<td style="border:none;padding:0px;"><b>Jumlah Telah Dibayar : </b>RM <?php echo number_format($j1->bayaran,2); ?></td>
								</tr>
								<tr>
									<td style="border:none;padding:0px;"><b>Baki Perlu Dibayar : </b>RM 
										<?php $jtotal = 0;
										$jtotal =  intval($j2->jumlah) - intval($j1->bayaran); 
										if($jtotal != 0){ 
											echo number_format($jtotal,2); 
										}else{ 
											echo 0; 
										}  ?></td>
								</tr>
							</table>
						</td>
						<td width="20%" style="border:none;">
							<div id="bcTarget"></div> 
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<center>
				<div style="font-size:10px;">
					Bil ini dijana oleh <?php echo $this->session->userdata('nama_user'); ?> melalui Sistem Caj Warisan Negeri Melaka
				</div>
				</center>
			</td>
		</tr>
	</table>
	<br>
</div>
<div class="span10 offset1">
	<table class="table table-bordered table-striped" style="font-size:12px;">
		<thead>
			<tr>
				<th width="70px;">Tarikh</th>
				<th width="40px;">Bil. Bilik Boleh Disewakan</th>
				<th width="40px;">Bil. Bilik Disewakan</th>
				<th width="40px;">In House</th>
				<th width="40px;">Complimentary</th>
				<th width="40px;">Bil. Bilik Dikenakan Caj Warisan</th>
				<th width="50px;">Caj Warisan</th>  
				<th width="140px;">Jumlah Caj Warisan Perlu Dibayar</th>
			</tr>
		</thead>
		<tbody>
			<?php
			if(isset($bils)){
				$count = count($bils);
				$j_bilik = 0;
				$j_bilik_disewa = 0;
				$j_in_house = 0;
				$j_compli = 0;
				$j_bayaran = 0;
				if($count > 0){
					foreach($bils as $bil):
						?>
						<tr>
							<td><?php echo $bil->tarikh_bayaran; ?></td>
							<td><?php echo $bil->bilik; $j_bilik = $j_bilik + $bil->bilik; ?></td>
							<td><?php echo $bil->bilik_disewa; $j_bilik_disewa = $j_bilik_disewa + $bil->bilik_disewa; ?></td>
							<td><?php echo $bil->in_house; $j_in_house = $j_in_house + $bil->in_house; ?></td>
							<td><?php echo $bil->compli; $j_compli = $j_compli + $bil->compli; ?></td>
							<td>
								<?php 
								echo $bil->bilik_disewa - $bil->in_house - $bil->compli;
								?>
							</td>
							<!-- <td>RM <?php echo $pbt->kadar_caj;?></td> -->
							<td>RM <?php if ($j2->tahun <= 2024) {echo '2.00';} else if ($j2->tahun > 2024) {echo $pbt->kadar_caj;} ?></td>
							<td>RM <?php echo number_format($bil->jumlah,2); $j_bayaran = $j_bayaran + $bil->jumlah; ?></td>
						</tr>
						<?php
					endforeach;
					?>
					<tr>
						<td>Jumlah</td>
						<td><?php echo $j_bilik; ?></td>
						<td><?php echo $j_bilik_disewa; ?></td>
						<td><?php echo $j_in_house; ?></td>
						<td><?php echo $j_compli; ?></td>
						<td>
							<?php 
							echo $j_bilik_disewa - $j_in_house - $j_compli;
							?>
						</td>
						<!-- <td>RM <?php echo $pbt->kadar_caj;?></td> -->
						<td>RM <?php if ($j2->tahun <= 2024) {echo '2.00';} else if ($j2->tahun > 2024) {echo $pbt->kadar_caj;} ?></td>
						<td>RM <?php echo number_format($j_bayaran,2); ?></td>
					</tr>
				<?php
				}
			}
			?>
		</tbody>
	</table>
</div>

<script>
$(document).ready(function(){
	var bc = $("#barcode_txt").val();
	$("#bcTarget").barcode(bc, "code128");  

	// $(".btn_cetak").click(function(){
		// var print = "div.PrintArea";
		// $( print ).printArea();
		// return false;
	// });
});
</script>
