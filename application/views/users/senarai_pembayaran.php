<div class="span10 offset1">
	<?php $attributes = array('name' => 'form10','id' => '', 'class' => 'form-inline');
	echo form_open('user/senarai_pembayaran' , $attributes);

	if(isset($form1_errors)) echo $form1_errors; ?>
	<label style="margin-left:28px;">Tahun</label>
	<select class="input span2" name="tahun" id="tahun">
		<option value="">Pilih Tahun</option>
		<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
		<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
		<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
	</select>
	<input type="submit" name="btn_cari" class="btn btn-success" value="Cari" />
</form>
</div>
<div class="span12" style="margin-left:0;">
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th width="60px;">Bulan</th>
				<th width="30px;">Tahun</th>
				<th width="30px;">Tarikh Akhir Bayaran</th>
				<th>Jumlah Perlu Bayaran</th>
				<th>Jumlah Bayaran</th>
				<th width="30px;">Tarikh Bayaran</th>
				<th width="50px;">No. Resit</th>
				<th width="120px;">Baki Perlu Dibayar</th>
			</tr>
			<tr>
				<th></th>
				<th></th>
				<th></th>
				<th>A</th>
				<th>B</th>
				<th></th>
				<th></th>
				<th>C = A - B</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>Januari</td>
				<td><?php echo $tahun; ?></td>
				<td>21-3-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 1){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 1){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 1){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 1){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 1){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Febuari</td>
				<td><?php echo $tahun; ?></td>
				<td>21-3-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 2){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 2){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 2){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 2){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 2){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Mac</td>
				<td><?php echo $tahun; ?></td>
				<td>21-3-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 3){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 3){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 3){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 3){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 3){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>April</td>
				<td><?php echo $tahun; ?></td>
				<td>21-6-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 4){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 4){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 4){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 4){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 4){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Mei</td>
				<td><?php echo $tahun; ?></td>
				<td>21-6-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 5){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 5){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 5){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 5){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 5){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Jun</td>
				<td><?php echo $tahun; ?></td>
				<td>21-6-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 6){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 6){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 6){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 6){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 6){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Julai</td>
				<td><?php echo $tahun; ?></td>
				<td>21-9-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 7){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 7){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 7){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 7){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 7){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Ogos</td>
				<td><?php echo $tahun; ?></td>
				<td>21-9-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 8){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 8){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 8){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 8){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 8){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>September</td>
				<td><?php echo $tahun; ?></td>
				<td>21-9-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 9){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 9){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 9){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 9){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 9){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Oktober</td>
				<td><?php echo $tahun; ?></td>
				<td>21-12-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 10){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 10){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 10){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 10){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 10){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>November</td>
				<td>2013</td>
				<td>21-12-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 11){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 11){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 11){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 11){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 11){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>Disember</td>
				<td>2013</td>
				<td>21-12-2013</td>
				<td>
					<?php
					foreach($bils as $bil):
						if($bil->bulan == 12){
							echo $bil->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 12){
							echo $item->jumlah;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 12){
							echo $item->tarikh_bayaran;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 12){
							echo $item->resit_pbt;
						}
					endforeach;
					?>
				</td>
				<td>
					<?php
					foreach($items as $item):
						if($item->bulan == 12){
							if($item->baki != null){
								echo $item->baki;
							}else{
								echo "Tiada Baki";
							}
						}
					endforeach;
					?>
				</td>
			</tr>
		</tbody>
	</table>
</div>