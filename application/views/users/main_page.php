<div class="span10 offset1" style="background-color:#FFF;padding-bottom:24px;padding-top:21px;border:3px solid #155072;">
	<center>
	<h3>Selamat Datang Pengusaha <?php echo $this->session->userdata('nama_hotel'); ?>
	</h3>
	<table>
			<tr>
				<td> <img alt="300x200" style="width: 300px; height: 200px;" src="<?php echo base_url(); ?>assets/img/sungai.jpg">&nbsp;&nbsp;  </td>
				<td> <marquee direction="up" style="width: 300px; height:200px;" scrolldelay="400">
					<?php foreach($item as $h): ?>
						<?php echo '<font size="4">'; echo $h->berita; echo '</font>';echo '<br>';?> <br>
					<?php endforeach; ?>
					 </marquee> 
				</td> 
			</tr>
			
		</table>	</center>
</div>
<script type="text/javascript">
$(document).ready(function(){
	var change = <?php echo $this->session->userdata('psw_change'); ?>;
	// alert(change);
	if(change == 1){
		// $('#amaran').dialog('open');
		alert("Selamat datang ke Sistem Caj Warisan. Sila tukar katalaluan anda untuk login kali pertama");
		location.href = 'hotel/ubahsuai_katalaluan';
	}
});
</script>