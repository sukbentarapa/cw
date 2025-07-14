<style>
.blink_me {
    padding: 2px;
    
    -webkit-animation-name: blinker;
    -webkit-animation-duration: 1.5s;
    -webkit-animation-timing-function: steps(1, start);
    -webkit-animation-iteration-count: infinite;
    
    -moz-animation-name: blinker;
    -moz-animation-duration: 1.5s;
    -moz-animation-timing-function: steps(1, start);
    -moz-animation-iteration-count: infinite;
    
    animation-name: blinker;
    animation-duration: 1.5s;
    animation-timing-function: steps(1, start);
    animation-iteration-count: infinite;
}

@-moz-keyframes blinker {  
    0% { background-color: none; }
    50% { background-color: red }
    100% { background-color: none; }
}

@-webkit-keyframes blinker {  
    0% { background-color: none; }
    50% { background-color: red }
    100% { background-color: none; }
}

@keyframes blinker {  
    0% { background-color: none; }
    50% { background-color: red }
    100% { background-color: none; }
}


</style>


<?php
			
			if ($semak <= '0'){
				?>
				
								
										
	<div class="span12 offset1 table-responsive" style="background-color:#FFF;padding-bottom:24px;padding-top:21px;border:3px solid #155072;display: inline-block;margin-left:0px;">

	
	<center>
	<h2>Selamat Datang <br><?php echo $nama;?></h2><font size='4' style='font-weight:bold;'> <?php echo $nama_jabatan;?></font>
	<br><br>
	

	<img alt="300x200" style="width: 150px; height:150px;" src="<?php echo base_url(); ?>assets/img/user.png">
		</div>		

				<?php
					}else{
					?>
					
					
					
					
					
	<div class="span12 offset1 table-responsive" style="background-color:#FFF;padding-bottom:24px;padding-top:21px;border:3px solid #155072;display: inline-block;margin-left:0px;">
	<table>
	<tr>	
	<center>
	<div style="float:right;margin-right:40px;"><br>
	<h2>Selamat Datang <br><?php echo $nama;?></h2><font size='4' style='font-weight:bold;'> <?php echo $nama_jabatan;?></font>
	<br><br>
	<img alt="300x200" style="width: 100px; height:100px;" src="<?php echo base_url(); ?>assets/img/arrow.png"><br><br><span class="blink_me">PERINGATAN!!! <br>STATUS KUNCI BAYARAN 60%. <br>MOHON PIHAK UKT KUNCI DENGAN SEGERA.</span>
	</div>
	<div style="float:right;margin-right:-40px;"><br>
	<img alt="300x200" style="width: 150px; height:150px;" src="<?php echo base_url(); ?>assets/img/user.png">
	</div>

	
	
	</tr>
	</center>
	<tr>
	<td>
	<center>
	
	<?php $n=1;?>
	<td>
		<table class="table table-bordered">
		<tr bgcolor="#A4A4A4">
		<td style='text-align:center;'>BIL</td>
		<td style='text-align:center;'>PBT</td>
		<td style='text-align:center;'>JUMLAH</td>
		<td style='text-align:center;'>TARIKH KUNCI</td>
		<td style='text-align:center;'>STATUS</td>
		</tr>
		<?php foreach($kunci as $kun): ?>
		<tr>
		<td style='text-align:center;'><?php echo $n++;?>
		</td>
		<td style='text-align:center;'><?php echo $kun->nama_singkat;?>
		</td>	
		<td style='text-align:center;'>
		RM <?php echo $kun->total;?>
		</td>
		<td style='text-align:center;'><?php echo $new_date_format = date('d-m-Y', strtotime($kun->tarikh_kunci));?></td>
		<td style='text-align:center;'><span class="blink_me">BELUM DIKUNCI</span></td>
		<tr>
		<?php
		endforeach;
		?>		
		</table>
	</td></center>
	</tr>
	
	</table>
</div>
				
				
				
				
				
				
				<?php
					}
		
			?>











