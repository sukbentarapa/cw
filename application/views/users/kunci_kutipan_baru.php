




<style type="text/css"> 
  input[type=checkbox]
{
 /* Double-sized Checkboxes */
 -ms-transform: scale(2); /* IE */
 -moz-transform: scale(2); /* FF */
 -webkit-transform: scale(2); /* Safari and Chrome */
 -o-transform: scale(2); /* Opera */
 padding: 10px;
 margin-left:10px;
}

</style>
<style>
.blink_me {
  animation: blinker 1s linear infinite;
}

@keyframes blinker {  
  50% { opacity: 0; }
}

</style>

<style>

#mydiv {
  background-color: yellow;
 border: 4px solid #a4a708;
padding: 10px;
}

</style>
 <body>
<div class="span12">
	<?php $attributes = array('name' => 'kunci_kutipan','id' => '', 'class' => 'form-horizontal', 'role' => 'form');
	echo form_open('hotel/kunci_kutipan_baru' , $attributes);
	?>
	<div class="control-group">
		<?php if(isset($form1_errors)) echo $form1_errors; ?>
		<?php // if(isset($dt_array)) print_r($dt_array); ?>
	</div>
	
	<table width='100%'>
		<tr>
			<td width='70%'>
				<table width='80%'>
					<tr>
						<td width="50px;">
							<label>Bulan</label>
						</td><td>
							<select class="input span8" name="bulan" id="bulan">
								<option value="">Pilih Bulan</option>
								<option value="1" <?php if(isset($bulan) AND $bulan == 1){ echo "selected"; } ?>>Januari</option>
								<option value="2" <?php if(isset($bulan) AND $bulan == 2){ echo "selected"; } ?>>Februari</option>
								<option value="3" <?php if(isset($bulan) AND $bulan == 3){ echo "selected"; } ?>>Mac</option>
								<option value="4" <?php if(isset($bulan) AND $bulan == 4){ echo "selected"; } ?>>April</option>
								<option value="5" <?php if(isset($bulan) AND $bulan == 5){ echo "selected"; } ?>>Mei</option>
								<option value="6" <?php if(isset($bulan) AND $bulan == 6){ echo "selected"; } ?>>Jun</option>
								<option value="7" <?php if(isset($bulan) AND $bulan == 7){ echo "selected"; } ?>>Julai</option>
								<option value="8" <?php if(isset($bulan) AND $bulan == 8){ echo "selected"; } ?>>Ogos</option>
								<option value="9" <?php if(isset($bulan) AND $bulan == 9){ echo "selected"; } ?>>September</option>
								<option value="10" <?php if(isset($bulan) AND $bulan == 10){ echo "selected"; } ?>>Oktober</option>
								<option value="11" <?php if(isset($bulan) AND $bulan == 11){ echo "selected"; } ?>>November</option>
								<option value="12" <?php if(isset($bulan) AND $bulan == 12){ echo "selected"; } ?>>Disember</option>
							</select>
							<input type="hidden" name="bulan1" id="bulan1" value="<?php echo $bulan; ?>" />
						</td>
						<td width="50px;">
							<label>Tahun</label>
						</td>
						<td width="100px;">
							<select class="input span9" name="tahun" id="tahun">
								<?php
								foreach($tahuns as $tahun1):
								?>
				
								<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($p_year) AND $p_year == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>
								<?php
								endforeach;
								?></select>
							<input type="hidden" name="tahun1" id="tahun1" value="<?php echo $tahun; ?>" />
						</td>
						<td>
							<input class="btn btn-info" type="submit" name="btn_cari" value="Cari"/>
						</td>
					</tr>
				</table>
			</td>
			<td  width='30%'>
				<table width='100%'>
					<tr>
						<td>
							<input style="float:right;" class="btn btn_simpan" type="submit" name="btn_simpan" value="Simpan"/>
						</td>
						<td width="85px">
							<input style="float:right;" class="btn btnKunci" type="submit" name="btn_kunci" value="Kunci Bil"/>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
<table>
<br><br>
<!--code untuk chehck value jika semua sama value seperti declare jum bilik!-->
<?php foreach($bilik as $bil): 
					?>
			<!--
			 <tr>
            <td class="first">Bil. Bilik <input type="text" size="2" value="<?php echo $bil->bil_bilik; ?>" readonly="true"/></td>
            <th id="one" class="first"><input type=checkbox id=chkOne> **Klik kotak jika bilangan bilik adalah sama.</th> 
               </tr>
			!-->
			
								
            <tr>
            <th class="first">Bil. Bilik <input type="text" id="b_bilik" size="2" value="<?php echo $bil->bil_bilik; ?>" readonly="true"/></td>
            <th id="one" class="first"><input type=checkbox id=chkOne> **Klik kotak jika bilangan bilik adalah sama.</th> 
           
				
               </tr>
           </table>
	 <?php
				endforeach;
				?>
	<br>


<div id="mydiv">
<br>
  <span class="blink_me"><font color="red" style="font-weight:bold;" size="5">MAKLUMAN</font></span><br><br>
  <!--<p><font size="2">Mulai 1 Januari 2020 , Bilangan Bilik Percuma (Complimentary Room) akan dihadkan kepada 20 bilik sebulan.</font></p>!-->
  <!--<p><font size="2">Mulai 23 Mac 2022 , Bilangan Bilik Percuma (Complimentary Room) akan dihadkan kepada 20 bilik sebulan.</font></p>!-->
	 <p><font size="2">Mulai 8 September 2022 , Bilangan Bilik Percuma (Complimentary Room) akan dihadkan kepada 10 bilik sebulan.</font></p>
	 <p><font size="2">Kenaikan 100% (2021 - 10 Unit)</font></p>
 <p><font size="2">Diharap Pihak Pegusaha Hotel maklum akan perkara ni.<br><br>Sekian, Terima Kasih</font></p>

</div>
	<table width="100%" class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th rowspan="2">Tarikh</th>
				<th>Bilangan Bilik Boleh Disewakan <i>(Room Available)</i></th>
				<th>Bilangan Bilik Disewakan / Dihuni <i>(Occupied Room)</i></th>
				<th>Bilangan Bilik Untuk Staff Dalaman <i>(House Use Room)</i></th>
				<th>Bilangan Bilik Percuma <i>(Complimentary Room)</i></th>
				<th>Bilangan Bilik Dikenakan Caj Warisan</th>
				
				<th>Kadar Caj Warisan</th>
				<th width="15%">Jumlah Caj Warisan Perlu Dibayar</th>
				<th width="20%" rowspan='2'>Bilangan Pengunjung</th>
			</tr>
			<tr>
				<td>A</td>
				<td>B</td>
				<td>C</td>
				<td>D</td>
				<td>E = B - C - D</td>
				<td>F</td>
				<td>G = E * F</td>
			</tr>
		</thead>
		<tbody>
			<?php
				$m_days = intval($days);
				$j_v1 = 0;
				$j_v2 = 0;
				$j_v3 = 0;
				$j_v4 = 0;
				$j_v5 = 0;
				$j_v6 = 0;
				$j_v7 = 0;
				$j_v8 = 0;
				for($i=1; $i <= $m_days; $i++){
					$dat = '';
					if($i < 10){
						if($bulan < 10){
							$bulan = intval($bulan);
							$dat = $tahun.'-0'.$bulan.'-0'.$i;
						}else{
							$dat = $tahun.'-'.$bulan.'-0'.$i;
						}
					}else{
						if($bulan < 10){
							$dat = $tahun.'-0'.$bulan.'-'.$i;
						}else{
							$dat = $tahun.'-'.$bulan.'-'.$i;
						}
					}
					
					$v1 = 0;
					$v2 = 0;
					$v3 = 0;
					$v4 = 0;
					$v5 = 0;
					$v6 = 0;
					$v7 = 0;
					$v8 = 0;
					
					foreach($items as $item):
						// $v = $item->tarikh_bayaran;
						if($item->tarikh_bayaran == $dat){
							$v1 = $item->bilik;
							$j_v1 = $j_v1 + $v1;
							$v2 = $item->bilik_disewa;
							$j_v2 = $j_v2 + $v2;
							$v3 = $item->in_house;
							$j_v3 = $j_v3 + $v3;
							$v4 = $item->compli;
							$j_v4 = $j_v4 + $v4;
							$v5 = $item->bilik_disewa - $item->in_house - $item->compli;
							$j_v5 = $j_v5 + $v5;
							$v6 = $item->jumlah;
							$j_v6 = $j_v6 + $v6;
							$v7 = $item->id;
							$v8 = $item->jum_pengunjung;
							$j_v8 = $j_v8 + $v8;
						}
					endforeach;
					?>
		<!--///NI YANG ASAL...KLU JADIKAN DIA TD NANTI KOTAK ADA COLOR//////////////////////
		<tr class="info txtMult">
						<td><?php echo $i; echo '/'; echo $bulan; echo '/'; echo $tahun; ?></td>
						<td class="first">
						<input type="text" name="a[]" class="val6 a input span7" value="<?php echo $v1; ?>" onkeypress="return isNumberKey(event)"/>
							</td><input type="hidden" name="tarikh[]" value="<?php echo $tahun;  echo '-'; echo $bulan; echo '-'; echo $i; ?>"/>
							<input type="hidden" name="bil[]" value="<?php echo $v7; ?>" />
						</td>
						<td>
							
							<input type="text" name="b[]" id="b[]"  class="val1 b input span7" value="<?php echo $v2; ?>" onkeypress="return isNumberKey(event)"/>
						</td>
						<td>
							<input type="text" name="c[]" id="c[]" class="val2 c input span7" value="<?php echo $v3; ?>" onkeypress="return isNumberKey(event)"/>
						</td>
						<td>
							<input type="text" name="d[]" id="d[]" class="val3 d input span7" value="<?php echo $v4; ?>" onkeypress="return isNumberKey(event)"/>
						</td>
						<td>
							<input type="text" name="e[]" id="e[]" class="val4 e input span8" value="<?php echo $v5; ?>" readonly="TRUE"/>
						</td>
						<td>
							RM 2.00
						</td>
						<td>
							<input type="text" name="g[]" id="g[]" class="val5 g input span12" value="<?php echo $v6; ?>" readonly="TRUE"/>
									
						</td>
					</tr>
		
		
		!-->
					<tr class="info txtMult">
						<th><?php echo $i; echo '/'; echo $bulan; echo '/'; echo $tahun; ?></th>
						<th class="first">
						<input type="text" name="a[]" class="val6 a input span7" value="<?php echo $v1; ?>" onkeypress="return isNumberKey(event)"/>
							</th><input type="hidden" name="tarikh[]" value="<?php echo $tahun;  echo '-'; echo $bulan; echo '-'; echo $i; ?>"/>
							<input type="hidden" name="bil[]" value="<?php echo $v7; ?>" />
						</th>
						<th>
							
							<input type="text" name="b[]" id="b[]"  class="val1 b input span7" value="<?php echo $v2; ?>" onkeypress="return isNumberKey(event)"/>
						</th>
						<th>
							<input type="text" name="c[]" id="c[]" class="val2 c input span7" value="<?php echo $v3; ?>" onkeypress="return isNumberKey(event)"/>
						</th>
						<th>
							<input type="text" name="d[]" id="d[]" class="val3 d input span7" value="<?php echo $v4; ?>" onkeypress="return isNumberKey(event)"/>
						</th>
						<th>
							<input type="text" name="e[]" id="e[]" class="val4 e input span8" value="<?php echo $v5; ?>" readonly="TRUE"/>
						</th>
						
						<th>
							RM <?php echo $kadar_caj;?>
						</th>
						<th>
						RM	
							<input type="text" name="k[]" id="k[]" class="input span9" value="<?php echo number_format($v6,2); ?>" readonly="TRUE"/>	
							<!--<input type="text" name="k[]" id="k[]" class="input span9"value="<?php echo number_format($v6,2); ?>" readonly="TRUE"/>!-->	
						 	<input type="hidden" name="g[]" id="g[]" class="val5 g input span9" value="<?php echo $v6; ?>" readonly="TRUE"/>	
						</th>
						<th><!--<div style="height:1%;width:80%;display:none" class="val9 alert alert-error" id="m_e">SILA ISI NAMA PENGAMBIL</div>!-->
						<div style="height:3%;width:60%;" class="alert alert-error hide">SILA MASUKKAN BILANGAN PENGUNJUNG</div>
							<input type="text" name="m[]" id="m[]" class="val8 m input span9" value="<?php echo $v8; ?>">
						</th>
					</tr>
					<?php
				}
			?>
			<tr>
			

			
			
				<td>Jumlah</td>
				<td>
				<span id="grandTotal5"></span><!--	<?php echo $j_v1; ?>!-->
							
				</td>
				<td>
				<span id="grandTotal"></span><!--<?php echo $j_v2; ?>!-->
				</td>
				<td>
				<span id="grandTotal1"></span><!--<?php echo $j_v3; ?>!-->
				</td>
				<td>
				<span id="grandTotal2"></span><!--<?php echo $j_v4; ?>!-->
				</td>
				<td>
				<span id="grandTotal3"></span><!--<?php echo $j_v5; ?>!-->
				</td>
				<td>
					RM <?php echo $kadar_caj;?>
				</td>
				<td>
					
				RM 	<span id="grandTotal4"><!--</span><?php echo $j_v6; ?>!-->
				</td>
				<td>
				<span id="grandTotal8"></span><!--<?php echo $j_v8; ?>!-->
				</td>
			</tr>
			<tr>
				<td>
				<input class="btn btn_export_csv" type="submit" name="btn_export_csv" id="btn_export_csv" value="Export CSV"/>
				</td>
				<td colspan=7>
					<input style="float:right;" class="btn btn_simpan" type="submit" name="btn_simpan" id="btn_simpan" value="Simpan"/>
				</td>
				<td>

				<input type="submit" class="btn btnKunci" name="btn_kunci" id="btn_kunci" value="Kunci Bil" />
			
</td>
			</tr>
		</tbody>
	</table>
	</form>
</div>






<script type="text/javascript">
$(document).ready(function(){

	$('.btnKunci').on("click", function() {
		// $( '#pengesahanMsg > p' ).html( "Perhatian! Maklumat ini akan disimpan dan anda bertanggungjawab terhadap" +
		// "ketepatan maklumat yang dilaporkan. Tindakan perundangan boleh dikenakan" + 
		// "jika anda mengemukakan maklumat palsu. Klik YA jika ingin meneruskan");
		// $( '#pengesahanMsg' ).dialog( 'open' );
		// $( '#pengesahanMsg' ).dialog({
			// autoOpen: false,
			// width:490,
			// buttons: {
				// 'YA': function() {
					// $( this ).dialog( 'close' );
					// return true;
				// },
				// 'TIDAK': function() {
					// $( this ).dialog( 'close' );
					
				// }
			// }
		// });  
		// return false;
		//return confirm("Bil yang telah dikunci tidak akan boleh diubahsuai. Adakah anda pasti?");
		// $( '#pengesahanMsg' ).dialog( 'open' );
		// return false;
		// alert('Bil yang telah dikunci tidak akan boleh diubahsuai');
		
	});
	
	// $('#btn_simpan').on("click", function() {
		// // $( ".a" ).each(function( index ) {
			
		// // });
	// });

});
</script>


<script>
function FillBilling(f) {
  if(f.billingtoo.checked == true) {
    f.a.value = f.bil_bilik.value;
  }
}
</script>
<script>
//$("input[type='checkbox']").change(function () {
 //if (this.checked) {
   //  var selectedClassName = $(this).parent("th").attr("class");
     //$("td."+selectedClassName+" input").each(function() {
     //    var cellValue = $(this).val();
      //   if (cellValue != "") {
        //     $("td."+selectedClassName+" input").val(cellValue);
         //    return false;    // break
       //  }
            
     //});
 //}
//});
</script>
<script>
$("input[type='checkbox']").change(function () {
 if (this.checked) {
     var selectedClassName = $(this).parent("th").attr("class");
     $("th."+selectedClassName+" input").each(function() {
         var cellValue = $(this).val();
         if (cellValue != "") {
             $("th."+selectedClassName+" input").val(cellValue);
             return false;    // break
         }
            
     });
 }
});
</script>
<script>
$(function(){
  // bind change event to procuring quantity
    ///////////////////////jika input b berubah/////////////////////////////////////////////////
  ///$('input[name="b[]"]').change(function(){//////
  $('input[name="b[]"]').keyup(function(){
    var $parentTR = $(this).closest('.info');
    // read value for current quantity.
    var b = $parentTR.find('input[name="b[]"]').val();
    var c = $parentTR.find('input[name="c[]"]').val();
	var d = $parentTR.find('input[name="d[]"]').val();
	//var h= 2.00;
	var h = <?php echo $kadar_caj;?>
	
    // read value for procuring quantity.
   // var b = $(this).val();

    // do substraction and set value in 5th column for updated quantity.
    var e = (parseFloat(b) - parseFloat(c) - parseFloat(d));
    var g = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toFixed(2);
    var k = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toLocaleString(undefined, {
  				minimumFractionDigits: 2,
  				maximumFractionDigits: 2
				});

 $parentTR.find('input[name="e[]"]').val(e );
 $parentTR.find('input[name="g[]"]').val(g );
 $parentTR.find('input[name="k[]"]').val(k );
  });
  ///////////////////////jika input c berubah/////////////////////////////////////////////////
  ////$('input[name="c[]"]').change(function(){////////
  $('input[name="c[]"]').keyup(function(){
    var $parentTR = $(this).closest('.info');
    // read value for current quantity.
    var b = $parentTR.find('input[name="b[]"]').val();
    var c = $parentTR.find('input[name="c[]"]').val();
	var d = $parentTR.find('input[name="d[]"]').val();
	//var h= 2.00;
	var h = <?php echo $kadar_caj;?>
	
    // read value for procuring quantity.
   // var b = $(this).val();

    // do substraction and set value in 5th column for updated quantity.
 var e = (parseFloat(b) - parseFloat(c) - parseFloat(d));
    var g = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toFixed(2);
 var k = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toLocaleString(undefined, {
  				minimumFractionDigits: 2,
  				maximumFractionDigits: 2
				})
 $parentTR.find('input[name="e[]"]').val(e );
 $parentTR.find('input[name="g[]"]').val(g );
 $parentTR.find('input[name="k[]"]').val(k );
  });
  ///////////////////////jika input d berubah/////////////////////////////////////////////////
  ///////////$('input[name="d[]"]').change(function(){////////



  $('input[name="d[]"]').keyup(function(){
    var $parentTR = $(this).closest('.info');
    // read value for current quantity.
    var b = $parentTR.find('input[name="b[]"]').val();
    var c = $parentTR.find('input[name="c[]"]').val();
	var d = $parentTR.find('input[name="d[]"]').val();
	//var h= 2.00;
	var h = <?php echo $kadar_caj;?>
    // read value for procuring quantity.
   // var b = $(this).val();

    // do substraction and set value in 5th column for updated quantity.
 var e = (parseFloat(b) - parseFloat(c) - parseFloat(d));
 var g = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toFixed(2);
 var k = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toLocaleString(undefined, {
 minimumFractionDigits: 2,
 maximumFractionDigits: 2
 })
 $parentTR.find('input[name="e[]"]').val(e );
 $parentTR.find('input[name="g[]"]').val(g );
 $parentTR.find('input[name="k[]"]').val(k );
 });


});
</script>











<script>
$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//body mouseover, je akan papar nilai yang dicalculate///
   $("body").mouseover(multInputs);
   function multInputs() {
       var mult = 0;
       var mult1 = 0;
       var mult2 = 0;
       var mult3 = 0;
       var mult4 = 0;
       var mult5 = 0;
	   var mult8 = 0;
       $("tr.txtMult").not('.odd').each(function () {           
           var $val1 = $('.val1', this).val();
           var $val2 = $('.val2', this).val();
           var $val3 = $('.val3', this).val();
			var $val4 = $('.val4', this).val();
           var $val5 = $('.val5', this).val();
            var $val6 = $('.val6', this).val();
			var $val8 = $('.val8', this).val();
	
           
           var $total = $val1++ ;
           var $total1 = $val2++ ;
           var $total2 = $val3++ ;
           var $total3 = $val4++ ;
           var $total4 = $val5++ ;
           var $total5 = $val6++ ;
		   var $total8 = $val8++ ;
           //$('.multTotal', this).text($total);
             
           mult += $total;
           mult1 += $total1;
           mult2 += $total2;
           mult3 += $total3;
           mult4 += $total4;
           mult5 += $total5;
		    mult8 += $total8;
       });
       
       $("#grandTotal").text(mult);
       $("#grandTotal1").text(mult1);
       $("#grandTotal2").text(mult2);
       $("#grandTotal3").text(mult3);
       $("#grandTotal4").text(mult4.toLocaleString(undefined, {
  				minimumFractionDigits: 2,
  				maximumFractionDigits: 2
				}));
        $("#grandTotal5").text(mult5);
		$("#grandTotal8").text(mult8);
		
		
		
		
   }
});
</script>
<script>
$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//bila body chnge termasuk input akan auto calculate update ///
   $("input").keyup(multInputs);
   function multInputs() {
       var mult = 0;
       var mult1 = 0;
       var mult2 = 0;
       var mult3 = 0;
       var mult4 = 0;
       var mult5 = 0;
	   var mult8 = 0;
       $("tr.txtMult").not('.odd').each(function () {           
           var $val1 = $('.val1', this).val();
           var $val2 = $('.val2', this).val();
           var $val3 = $('.val3', this).val();
			var $val4 = $('.val4', this).val();
           var $val5 = $('.val5', this).val();
             var $val6 = $('.val6', this).val();
			 var $val8 = $('.val8', this).val();
           
           var $total = $val1++ ;
           var $total1 = $val2++ ;
           var $total2 = $val3++ ;
           var $total3 = $val4++ ;
           var $total4 = $val5++ ;
           var $total5 = $val6++ ;
		    var $total8 = $val8++ ;
           //$('.multTotal', this).text($total);
   
           
           mult += $total;
           mult1 += $total1;
           mult2 += $total2;
           mult3 += $total3;
           mult4 += $total4;
            mult5 += $total5;
			mult8 += $total8;
       });
       
       $("#grandTotal").text(mult);
       $("#grandTotal1").text(mult1);
       $("#grandTotal2").text(mult2);
       $("#grandTotal3").text(mult3);
       $("#grandTotal4").text(mult4.toLocaleString(undefined, {
  				minimumFractionDigits: 2,
  				maximumFractionDigits: 2
				}));
       $("#grandTotal5").text(mult5);
	    $("#grandTotal8").text(mult8);
   }
});
</script>

<script>
//$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//bila body chnge termasuk input akan auto calculate update ///
   //$("body").change(multInputs);
  // function multInputs() {
     //  var mult = 0;
      // var mult1 = 0;
      // var mult2 = 0;
      // var mult3 = 0;
     //  var mult4 = 0;
     //  var mult5 = 0;
     //  $("tr.txtMult").not('.odd').each(function () {           
        //   var $val1 = $('.val1', this).val();
       //    var $val2 = $('.val2', this).val();
        //   var $val3 = $('.val3', this).val();
		//	var $val4 = $('.val4', this).val();
        //   var $val5 = $('.val5', this).val();
       //      var $val6 = $('.val6', this).val();
           
        //   var $total = $val1++ ;
        //   var $total1 = $val2++ ;
        //   var $total2 = $val3++ ;
        //   var $total3 = $val4++ ;
        //   var $total4 = $val5++ ;
        //   var $total5 = $val6++ ;
           //$('.multTotal', this).text($total);
   
           
         //  mult += $total;
           mult1 += $total1;
       //    mult2 += $total2;
        //   mult3 += $total3;
        //   mult4 += $total4;
        //    mult5 += $total5;
      // });
       
     //  $("#grandTotal").text(mult.toFixed(2));
     //  $("#grandTotal1").text(mult1.toFixed(2));
     //  $("#grandTotal2").text(mult2.toFixed(2));
     //  $("#grandTotal3").text(mult3.toFixed(2));
     //  $("#grandTotal4").text(mult4.toFixed(2));
      //  $("#grandTotal5").text(mult5.toFixed(2));
   //}
//});
</script>




<!--code untuk hadkan bilik 50 dan 10 bilik
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////!-->

<!--<script>
//$(document).ready(function(){
//var tahun = document.getElementById("tahun").value;
//alert(x);
});

</script>!-->

<script type="text/javascript">
$(document).ready(function(){

var tahun = document.getElementById("tahun").value;


$('input[name="d[]"]').keyup(function(){
//alert('ggg');
var total = document.getElementById("grandTotal2").innerText;
    if(total >= 11 && tahun >= 2022) {

$(this).val('0');

swal({
title: "Peringatan!",
text: "Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.",
icon: "error",
closeOnClickOutside: false,
});


/////ni jika tahun kunci <= 2021 bilik yg boleh reserved = 50bilik////////////////////////////
}else if(total >= 51 && tahun <= 2021){
$(this).val('0');

swal({
title: "Peringatan!",
text: "Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 50 Bilik.",
icon: "error",
closeOnClickOutside: false,
});

}else{
/////alert('test');
}

});
	});
</script>

<script>

$(document).ready(function(){

$('input').hover(function(){

 var $parentTR = $(this).closest('.info');
    // read value for current quantity.
    var b = $parentTR.find('input[name="b[]"]').val();
	
	
    var c = $parentTR.find('input[name="c[]"]').val();
	var d = $parentTR.find('input[name="d[]"]').val();
	var m = $parentTR.find('input[name="m[]"]').val();
	//var h= 2.00;
	var h = <?php echo $kadar_caj;?>
    // read value for procuring quantity.
   // var b = $(this).val();

    // do substraction and set value in 5th column for updated quantity.
 var e = (parseFloat(b) - parseFloat(c) - parseFloat(d));
 var g = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toFixed(2);
 var k = ((parseFloat(b) - parseFloat(c) - parseFloat(d)) * parseFloat(h)).toLocaleString(undefined, {
 minimumFractionDigits: 2,
 maximumFractionDigits: 2
 })
 $parentTR.find('input[name="e[]"]').val(e );
 $parentTR.find('input[name="g[]"]').val(g );
 $parentTR.find('input[name="k[]"]').val(k );





});

});


</script>

<!--tutup code hadkan bilik 50///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////!-->










<!--///////////////////////////ni yang untuk lebih sepuluh bilik/////////////////////////////////////////////////////////////////////////////!-->

<!--<script type="text/javascript">
$(document).ready(function(){

 $('input[name="d[]"]').keyup(function(){



var total = document.getElementById("grandTotal2").innerText;
    if($(this).val() >= 11) {

swal({
  title: "Peringatan!",
  text: "Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.",
  icon: "error",
});
//swal("Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.", "", "error");
	//swal.fire('Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.');

$(this).val('0');

//$('input[name="e[]"]').val('0');  
//$('input[name="g[]"]').val('0');
//$('input[name="k[]"]').val('0');
//$(this).val('');
    } else if(total >= 11) {
swal({
  title: "Peringatan!",
  text: "Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.",
  icon: "error",
});
;
//swal("Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.", "", "error");
	//swal.fire('Bilangan Bilik Percuma (Complimentary Room) Tidak Boleh Lebih Dari 10 Bilik.');
       $(this).val('0');
//$('input[name="g[]"]').val('0');
 //$('input[name="e[]"]').val('0');  
// $('input[name="k[]"]').val('0');
    }else{
///alert;
}
});
	});
</script>!-->

<!--///////////////////////////ni yang untuk lebih sepuluh bilik/////////////////////////////////////////////////////////////////////////////!-->




<!--ni guna form submit..nanti dia jadi dekat semua button..bukan button simpan je<script>
$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//body mouseover, je akan papar nilai yang dicalculate///
   $("form").submit(multInputs);
   function multInputs(event) {
	   
       $("tr.txtMult").not('.odd').each(function () {           
           var $val1 = $('.val1', this).val();
			var $val8 = $('.val8', this).val();
			
			if($val1 > '0' && $val8 < '1'){
			swal({
title: "Peringatan!",
text: "Ruangan Bilangan Pengunjung Wajib Diisi.",
icon: "error",
closeOnClickOutside: false,
});
//document.getElementById('.val8', this).style.display ='block';  // to display
$('.alert-error', this).show();
	event.preventDefault();		
			}
	
			
          
           
       });
       
     
		
		
		
		
   }
});
</script>!-->


<script>
$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//body mouseover, je akan papar nilai yang dicalculate///
   //$("form").submit(multInputs);
   $('.btn_simpan').on("click", function(multInputs) {
	  // alert('hello');
       $("tr.txtMult").not('.odd').each(function () {           
           var $val1 = $('.val1', this).val();
			var $val8 = $('.val8', this).val();
			
			if($val1 > '0' && $val8 < '1'){
			swal({
title: "Peringatan!",
text: "Ruangan Bilangan Pengunjung Wajib Diisi.",
icon: "error",
closeOnClickOutside: false,
});
//document.getElementById('.val8', this).style.display ='block';  // to display
$('.alert-error', this).show();
	event.preventDefault();		
			}
	
			
          
           
       });
       
     
		
		
		
		
   });
 
});
</script>


<script>
$(document).ready(function () {
////atau guna ini////////$("input").change(multInputs);////
//body mouseover, je akan papar nilai yang dicalculate///
	$('.btnKunci').on("click", function(multInputs) {
		
	return confirm("Bil yang telah dikunci tidak akan boleh diubahsuai. Adakah anda pasti?");  	
		

		
		
  // $(".btnKunci").click(multInputs);
 
  
   
  // return confirm("Bil yang telah dikunci tidak akan boleh diubahsuai. Adakah anda pasti?");  
   function multInputs(event) {
	   
      
       $("tr.txtMult").not('.odd').each(function () {           
           var $val1 = $('.val1', this).val();
			var $val8 = $('.val8', this).val();
			
			if($val1 > '0' && $val8 < '1'){
			swal({
title: "Peringatan!",
text: "Ruangan Bilangan Pengunjung Wajib Diisi.",
icon: "error",
closeOnClickOutside: false,
});
//document.getElementById('.val8', this).style.display ='block';  // to display
$('.alert-error', this).show();
	event.preventDefault();		
			}			
         
       });
       
     
		
		 
		
		
   }
});
});
</script>





<!--ini untuk semak jika bil bilik yg declare lebih dari yg diset oleh pbt!-->

<script>

$(document).ready(function(){

var b_bilik = document.getElementById("b_bilik").value;
//var b_bilik = '178';
$('input[name="b[]"]').keyup(function(){

//alert('test');

 var $parentTR = $(this).closest('.info');
    // read value for current quantity.
    var b = $parentTR.find('input[name="b[]"]').val();
	
	//alert(b_bilik);
//alert(b);
	if(parseInt(b) >= parseInt(b_bilik)){
		swal({
title: "Peringatan!",
text: "Bilangan Bilik Yang Diisi telah lebih dari Bilangan bilik sedia ada pada hari ini.",
icon: "error",
closeOnClickOutside: false,
});

	}


});

});


</script>











<!--/////////////////////////////////////////////////////////////////////!-->
