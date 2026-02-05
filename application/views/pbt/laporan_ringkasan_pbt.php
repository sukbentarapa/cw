

<script>

var tableToExcel = (function() {



  var uri = 'data:application/vnd.ms-excel;base64,'



    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'



    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }



    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }



  return function(table, name) {



    if (!table.nodeType) table = document.getElementById(table)



    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}



    window.location.href = uri + base64(format(template, ctx))



  }



})()



</script>






<style>



 #nav {font-size:0.99em; width:150px;}



#nav ul {margin:0px; padding:0px;}



#nav li {list-style: none;} 







ul.top-level {text-align: center;



    font-size: 18px;



    font-weight: normal;



    font-family: Verdana;



    padding: 8px;



    color: #D20074;



    border-bottom: 1px solid #6F6F6F;



    height: 100%;



    /* Mozilla: */



    background: -moz-linear-gradient(top, #AFF5F7, #170CEE); 



    /* Chrome, Safari:*/



    background: -webkit-gradient(linear, left top, left bottom, from(#AFF5F7), to(#170CEE));



    /* MSIE */



    //filter : progid:DXImageTransform.Microsoft.gradient(startColorstr='#FFFFFF', endColorstr='#E2E2E2');



    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#AFF5F7', endColorstr='#170CEE',GradientType=0 ); /* IE6-9 */



    /* Opera 11.10 + */



    background-image: -o-linear-gradient(top, #AFF5F7, #170CEE);



background-repeat: repeat-x;

}

ul.top-level li {



 border: #1911F7 solid; 



 border-width: 1px;

}



 #nav ul.sub-level {border:1px solid yellow;}



#nav a {



 color: #000000;



 cursor: pointer;



 display:block;



 height:37px;



 line-height: 25px;



 text-indent: 20px;



 text-decoration:none;



 width:1000px;



}



#nav a:hover{



 text-decoration:none;



}







#nav li:hover {



 background: #f90;



 position: relative;



}



ul.sub-level {



    display: none;  



}



li:hover .sub-level {



    background: #999;



    border: #fff solid;



    border-width: 1px;



    display: block;



    position: absolute;



    left: 150px;



    top: -1px;



}



ul.sub-level li {



    border: none;



    float:left;



    width:150px;



}







#nav .sub-level {



    background: #FFFFFF;



}



 </style>

<input type="button" onclick="tableToExcel('testTable', 'sheet1')" value="Export to Excel">
<?php
$CI =& get_instance();
$link = $CI->db->conn_id;
$result = mysqli_query($link, "SELECT * from bayaran_resit

join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id

group by bayaran_bulan.tahun order by bayaran_bulan.tahun");

$n=1;
$id_jab = $_SESSION['id_pbt'];


$totalKeseluruhan = 0;

$totalKeseluruhan_60 =0;

$resultK = mysqli_query($link, "SELECT id,nama_singkat from jabatan where kat_jabatan=1 and id = $id_jab order by rank asc;");

if(!isset($_POST['Submit'])){

echo "<table id='testTable' width = 800 align=center border=1 cellpadding=0 cellspacing=0>";
echo "<tr>";
echo "<td align='center' colspan='7'><br>LAPORAN KUTIPAN CAJ WARISAN&nbsp<br></td>";
echo "<tr>";

echo "<th bgcolor='#99FF33' width=50>".'BIL'."</th>";
echo "<th bgcolor='#99FF33' width=350>". 'TAHUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33' width=250>". $rowK['nama_singkat'] ."</th>";}
echo "</tr>";

while($row = mysqli_fetch_array($result))
  {
$resultK1 = mysqli_query($link, "SELECT id from jabatan where kat_jabatan=1 and id = $id_jab order by rank asc ;");
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='center'>" . $n++ . "&nbsp;</td>";

echo "<td>&nbsp;&nbsp;Jumlah Isytihar Tahun " . $row['tahun'] . "&nbsp;</td>";

$jumlah=0;



while($rowK1 = mysqli_fetch_array($resultK1))



  {



	  $tahun=$row['tahun'];

	  $id_pbt = $rowK1['id'];

	  $result1 = mysqli_query($link, "select sum(bayaran_bulan.jumlah) from bayaran_bulan
	  join hotels on hotels.id=bayaran_bulan.id_hotel where bayaran_bulan.tahun=$tahun and hotels.id_pbt=$id_pbt
	  and bayaran_bulan.status_bayaran <> 2 and hotels.status_hotel <>'3' limit 1
	  ");



	  $row1 = mysqli_fetch_array($result1 );

	  $num_rows = $row1[0];



	  $jumlah = $jumlah + $num_rows;

	  echo "<td align='center'>" . number_format($num_rows,2) . " </a></td>";  
}

echo "</tr>";}

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='right' colspan='2' bgcolor='#99FF33'>&nbsp;<strong>Jumlah Kutipan Terkumpul</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK2 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 and id = $id_jab ;");

while($rowK2 = mysqli_fetch_array($resultK2))

  {



	  $id_pbt=$rowK2['id'];


	  $result2 = mysqli_query($link, "select sum(jumlah) from hotels
join bayaran_bulan on hotels.id=bayaran_bulan.id_hotel
where hotels.status_hotel <> 3
and hotels.id_pbt = $id_pbt
and bayaran_bulan.status_bayaran <> 2
");



	  $row2 = mysqli_fetch_array($result2);



	  $num_rows = $row2[0];

	  $total_60 = $num_rows *60/100;

	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;


echo "<td align='center' bgcolor='#99FF33'><strong><font color='#FF0000'>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";

}
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";


//-------------------------------//TABLE UNTUK REPORT BAYARAN PBT KE UKT//////-------------------------------------------------
//guna sql ni jika nak table tahun keluar based pada tarikh_bayar

//$result = mysqli_query($link, "SELECT * from kunci_kn

//join kn_bayaran on kn_bayaran.id_kunci_kn = kunci_kn.id 

//group by YEAR(kunci_kn.tarikh_bayar)

//order by YEAR(kunci_kn.tarikh_bayar)

//");

$result = mysqli_query($link, "SELECT * from kunci_kn

join kn_bayaran on kn_bayaran.id_kunci_kn = kunci_kn.id 

group by kn_bayaran.tahun

order by kn_bayaran.tahun

");

			



$n=1;



$totalKeseluruhan = 0;

$totalKeseluruhan_60 =0;

$resultK = mysqli_query($link, "SELECT id,nama_singkat from jabatan where kat_jabatan=1 and id = $id_jab order by rank asc ;");

echo "<tr>";

echo "<td align='center' colspan='7'><br><br>LAPORAN PRESTASI PEMBAYARAN HOTEL&nbsp<br></td>";

echo "<tr>";

echo "<th bgcolor='#99FF33'>".'BIL'."</th>";

echo "<th bgcolor='#99FF33'>". 'TAHUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33'>". $rowK['nama_singkat'] ."</th>";}
echo "</tr>";

$resultT = mysqli_query($link, "SELECT * from bayaran_resit
where status_bayaran = 'semasa'
group by year(tarikh_bayaran)");
while($rowT = mysqli_fetch_array($resultT))
  {



$resultK1 = mysqli_query($link, "SELECT id from jabatan where kat_jabatan=1 and id = $id_jab ;");



//coding for count total permohonan mengikut jenis bantuan





echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td align='center'>" . $n++ . "&nbsp;</td>";



//guna echo ni jika nak convert tarikh bayar kepada tahun sahaja.

echo "<td>&nbsp;&nbsp;Jumlah Bayaran Tahun " .date('Y',strtotime(str_replace('-','/',$rowT['tarikh_bayaran']))). "&nbsp;</td>";

//echo "<td>&nbsp;&nbsp;Jumlah Bayaran Tahun " . $row['tahun'] . "&nbsp;</td>";

$jumlah=0;

while($rowK1 = mysqli_fetch_array($resultK1))



  {



		

		$id_pbt = $rowK1['id'];

		$tahun_tarikh_bayar = $rowT['tarikh_bayaran'];

		$tahun = date("Y", strtotime($tahun_tarikh_bayar));


		//result keluarkan bayaran

		$result1 = mysqli_query($link, "select sum(bayaran) from bayaran_resit
	  	where YEAR(bayaran_resit.tarikh_bayaran)=$tahun and bayaran_resit.id_pbt=$id_pbt and bayaran_resit.status_resit <> '2'
		and bayaran_resit.status_resit <> '3'
	  	");



		$row1 = mysqli_fetch_array($result1 );

	  	$num_rows = $row1[0];

	  	$jumlah = $jumlah + $num_rows;



//echo "<td align='center'><a target=frame2 title='Sila Klik' href='" ."topdf_terjual_bukanbumi_all/". $rowK1['id'] . "/$id_dun'>" . $num_rows . " </a></td>";  

echo "<td align='center'>" . number_format($num_rows,2) . " </a></td>";  

}

echo "</tr>";}

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Bayaran Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK2 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 and id = $id_jab ;");

while($rowK2 = mysqli_fetch_array($resultK2))

  {

	  $id_pbt=$rowK2['id'];

	  $result2 = mysqli_query($link, "select sum(bayaran) from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  where bayaran_resit.id_pbt=$id_pbt and bayaran_resit.status_resit <> '2'
	  and bayaran_resit.status_resit <> '3'
		");

	  $row2 = mysqli_fetch_array($result2);

	  $num_rows = $row2[0];

	  $total_60 = $num_rows *60/100;

	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;

echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";

}
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='right' colspan='2' bgcolor='#99FF33'>&nbsp;<strong>Jumlah Tunggakan Hotel Kepada PBT</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK3 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 and id = $id_jab ;");

while($rowK3 = mysqli_fetch_array($resultK3))

  {



	  $id_pbt=$rowK3['id'];



	  $result3 = mysqli_query($link, "select sum(jumlah) from hotels
join bayaran_bulan on hotels.id=bayaran_bulan.id_hotel
where hotels.status_hotel <> 3
and hotels.id_pbt = $id_pbt
and bayaran_bulan.status_bayaran <> 2
");




	  $row3 = mysqli_fetch_array($result3);

	  

	  

	  

	  $result4 = mysqli_query($link, "select sum(bayaran) from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  where bayaran_resit.id_pbt=$id_pbt and bayaran_resit.status_resit <> 2
		");



	  $row4 = mysqli_fetch_array($result4);

	  

	  $num_rows4 = $row4[0];

	  $num_rows3 = $row3[0];

	$tungggakan = $num_rows3 - $num_rows4;

	$total_Keseluruhan = $totalKeseluruhan_60 - $totalKeseluruhan;  

echo "<td align='center' bgcolor='#99FF33'><strong><font color='#FF0000'>" . number_format($tungggakan,2). "</strong>&nbsp;</td>";

}

echo "</tr>";

echo "</table>";

}











/* jgn guna dulu coz kina nak dun dan tarikh required kena pilih



//---------------------------bila date1 adn date2 ada value----------------------------//







else if(empty($min) && empty($dun) && !empty($max)  && !empty($date1) && !empty($date2)){



$resultK = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");







echo "<table id='testTable' width = 700 align=center border=1 cellpadding=0 cellspacing=0>";



echo "<tr>";



echo "<th bgcolor='#99FF33'>".'BIL'."</th>";



echo "<th bgcolor='#99FF33'>". 'DUN' ."</th>";



while($rowK = mysqli_fetch_array($resultK))



  {



echo "<th bgcolor='#99FF33'>". $rowK['type_detail'] ."</th>";}



echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";



echo "</tr>";



while($row = mysqli_fetch_array($result))



  {



$resultK1 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



//coding for count total permohonan mengikut jenis bantuan











echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td align='center'>" . $n++ . "&nbsp;</td>";



echo "<td>&nbsp;&nbsp;" . $row['nama_dun'] . "&nbsp;</td>";



$jumlah=0;



while($rowK1 = mysqli_fetch_array($resultK1))



  {



	   $id_dun = $row['id_dun'];



	  $id=$rowK1['id'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



		//coding dari mun ////



		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));



		//$row04 = mysqli_fetch_array($query04);



		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;







	  $result7 = mysqli_query($link, "SELECT kemaskini_hartanah.total_lotbumi_terjual



FROM kemaskini_hartanah



JOIN properties ON kemaskini_hartanah.id_property = properties.id



WHERE properties.property_type = '$id'



AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'







AND properties.dun='$id_dun'











AND properties.id_agensi = '$id_agensi'");



	  



	  $row7 = mysqli_fetch_array($result7 );



	  $num_rows = $row7[0];



	



	  $jumlah = $jumlah + $num_rows;



echo "<td align='center'><a target=frame2 href='" ."topdf_all_belum_terjual_date/". $rowK1['id'] . "/$id_daerah'>" . number_format($num_rows,2) . "</a></td>"; } 







//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";}



echo "<td align='center'><b>" . number_format($jumlah) . "</b>&nbsp;</td>";



echo "</tr>";}



echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";







$resultK2 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



while($rowK2 = mysqli_fetch_array($resultK2))



  {



	  $id=$rowK2['id'];



	  $id_dun = $row['id_dun'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



	  $result8 = mysqli_query($link, "SELECT kemaskini_hartanah.total_lotbumi_terjual



		FROM kemaskini_hartanah



		JOIN properties ON kemaskini_hartanah.id_property = properties.id



		JOIN dun ON properties.dun = dun.id_dun



		WHERE properties.property_type = '$id'



		AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'







		AND properties.daerah='$daerah'



		AND properties.id_agensi = '$id_agensi'");



	



	  $row8 = mysqli_fetch_array($result8);



	  $num_rows = $row8[0];



	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;



	  



echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";}



echo "<td align='center'><strong><font color='#FF0000'>" . number_format($totalKeseluruhan,2) . "</font></strong>&nbsp;</td>";



echo "</tr>";



echo "</table>";



}*/







//------------------bila dun,date1,date2 post----------------------//



else if(!empty($dun) && !empty($date1) && !empty($date2) && empty($min) && empty($max)) {

$resultK = mysqli_query($link, "SELECT property_types.type_detail,property_types.id

FROM `property_types` join properties ON property_types.id=properties.property_type 

where properties.id_agensi=$id_agensi 

group by property_types.id");

echo "<table id='testTable' width = 910 align=center border=1 cellpadding=0 cellspacing=0>";

echo "<tr>";

echo "<th bgcolor='#99FF33'>".'BIL'."</th>";

echo "<th bgcolor='#99FF33'>". 'DUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33'>". $rowK['type_detail'] ."</th>";}

echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";

echo "</tr>";

$resultK1 = mysqli_query($link, "SELECT property_types.type_detail,property_types.id

FROM `property_types` join properties ON property_types.id=properties.property_type 

where properties.id_agensi=$id_agensi 

group by property_types.id");	  

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='center'>" . $n++ . "&nbsp;</td>";

$resultA = mysqli_query($link, "SELECT * FROM dun");

while($rowA = mysqli_fetch_array($resultA))

  {

     if($rowA['id_dun'] == $dun){

		 echo "<td>&nbsp;&nbsp;" .$rowA['nama_dun']. "&nbsp;</td>";

		

    }}

$jumlah=0;

while($rowK1 = mysqli_fetch_array($resultK1))

  {

		$id=$rowK1['id'];

		$id_agensi = $_SESSION['agensi'];

		//coding dari mun ////

		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));

		//$row04 = mysqli_fetch_array($query04);

		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;

$result3 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual), properties.dun, dun.nama_dun, properties.property_type, properties.property_type, property_types.type_detail

FROM properties

JOIN kemaskini_hartanah ON properties.id = kemaskini_hartanah.id_property

JOIN dun ON properties.dun = dun.id_dun

JOIN property_types ON properties.property_type = property_types.id

WHERE properties.property_type = '$id'

AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1 00:00:00' AND '$date2 23:59:59'

AND properties.dun='$dun'

AND properties.id_agensi = '$id_agensi'");

		$row3 = mysqli_fetch_array($result3 );

		$num_rows = $row3[0];

		$jumlah = $jumlah + $num_rows;

echo "<td align='center'><a target=frame2 title='Sila Klik' href='" ."topdf_terjual_dun_date_bukanbumi/". $rowK1['id'] . "/$date1/$date2/$dun'>" . $num_rows . "</a></td>";}  

//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";

echo "<td align='center'><b>" . number_format($jumlah,2) . "</b>&nbsp;</td>";

echo "</tr>";

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";

/*echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK2 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



while($rowK2 = mysqli_fetch_array($resultK2))



  {



	  $id=$rowK2['id'];



	  $id_dun = $row['id_dun'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



	   $result4 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual)



FROM kemaskini_hartanah



JOIN properties ON kemaskini_hartanah.id_property = properties.id



WHERE properties.property_type = '$id'



AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'



AND properties.dun='$dun'



AND properties.id_agensi = '$id_agensi'");



	



	  $row4 = mysqli_fetch_array($result4);



	  $num_rows = $row4[0];



	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;



	  



echo "<td align='center'><strong>" . $num_rows . "</strong>&nbsp;</td>";}



echo "<td align='center'><strong><font color='#FF0000'>" . $totalKeseluruhan . "</font></strong>&nbsp;</td>";

*/

echo "</tr>";



echo "</table>";



}







//--------------------jika post dun,min,max,date1 dan date2-------------------------------//



else if(!empty($dun) && !empty($date1) && !empty($date2) && !empty($min) && !empty($max)){

$resultK = mysqli_query($link, "SELECT property_types.type_detail,property_types.id

FROM `property_types` join properties ON property_types.id=properties.property_type 

where properties.id_agensi=$id_agensi 

group by property_types.id");

echo "<table id='testTable' width = 910 align=center border=1 cellpadding=0 cellspacing=0>";

echo "<tr>";

echo "<th bgcolor='#99FF33'>".'BIL'."</th>";

echo "<th bgcolor='#99FF33'>". 'DUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33'>". $rowK['type_detail'] ."</th>";}

echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";

echo "</tr>";

$resultK1 = mysqli_query($link, "SELECT property_types.type_detail,property_types.id

FROM `property_types` join properties ON property_types.id=properties.property_type 

where properties.id_agensi=$id_agensi 

group by property_types.id");	  

//coding for count total permohonan mengikut jenis bantuan

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='center'>" . $n++ . "&nbsp;</td>";

$resultA = mysqli_query($link, "SELECT * FROM dun");

while($rowA = mysqli_fetch_array($resultA))

  {

     if($rowA['id_dun'] == $dun){

		 echo "<td>&nbsp;&nbsp;" .$rowA['nama_dun']. "&nbsp;</td>";

		

    }}

$jumlah=0;

while($rowK1 = mysqli_fetch_array($resultK1))

  {

	  $id=$rowK1['id'];

	  $id_agensi = $_SESSION['agensi'];

		//coding dari mun ////

		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));

		//$row04 = mysqli_fetch_array($query04);

		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;

	  $result5 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual)

FROM kemaskini_hartanah

JOIN properties ON kemaskini_hartanah.id_property = properties.id

WHERE properties.property_type = '$id'

AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'

AND properties.property_pricemin >= '$min'

AND properties.property_pricemax <= '$max'

AND properties.dun='$dun'

AND properties.id_agensi = '$id_agensi'");

	  $row5 = mysqli_fetch_array($result5 );

	  $num_rows = $row5[0];

	  $jumlah = $jumlah + $num_rows;

echo "<td align='center'><a target=frame2 title='Sila Klik' href='" ."topdf_terjual_dun_date_harga_bukanbumi/". $rowK1['id'] . "/$date1/$date2/$dun/$min/$max'>" . $num_rows . "</a></td>";}  

//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";

echo "<td align='center'><b>" . $jumlah . "</b>&nbsp;</td>";

echo "</tr>";

echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";

/*echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";







$resultK2 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



while($rowK2 = mysqli_fetch_array($resultK2))



  {



	  $id=$rowK2['id'];



	  $id_dun = $row['id_dun'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



	  $result6 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual)



FROM kemaskini_hartanah



JOIN properties ON kemaskini_hartanah.id_property = properties.id



WHERE properties.property_type = '$id'



AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'



AND properties.property_pricemin >= '$min'



AND properties.property_pricemax <= '$max'



AND properties.dun='$dun'



AND properties.id_agensi = '$id_agensi'");



	



	  $row6 = mysqli_fetch_array($result6);



	  $num_rows = $row6[0];



	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;



	  



echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";}



echo "<td align='center'><strong><font color='#FF0000'>" . number_format($totalKeseluruhan,2) . "</font></strong>&nbsp;</td>";

*/

echo "</tr>";



echo "</table>";



}







//--------------------jika post min,max,date1 dan date2-------------------------------dapati bila date1 dan date2 required condition ni x function//



/*else if(!empty($min) && !empty($max) && !empty($date1) && !empty($date2)){



$resultK = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");







echo "<table id='testTable' width = 910 align=center border=1 cellpadding=0 cellspacing=0>";



echo "<tr>";



echo "<th bgcolor='#99FF33'>".'BIL'."</th>";



echo "<th bgcolor='#99FF33'>". 'DAERAH' ."</th>";



while($rowK = mysqli_fetch_array($resultK))



  {



echo "<th bgcolor='#99FF33'>". $rowK['type_detail'] ."</th>";}



echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";



echo "</tr>";



while($row = mysqli_fetch_array($result))



  {



$resultK1 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



//coding for count total permohonan mengikut jenis bantuan











echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td align='center'>" . $n++ . "&nbsp;</td>";



echo "<td>&nbsp;&nbsp;" . $row['nama_dun'] . "&nbsp;</td>";



$jumlah=0;



while($rowK1 = mysqli_fetch_array($resultK1))



  {



	   $id_dun = $row['id_dun'];



	  $id=$rowK1['id'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



	  



		//coding dari mun ////



		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));



		//$row04 = mysqli_fetch_array($query04);



		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;







	  $result5 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual)



FROM kemaskini_hartanah



JOIN properties ON kemaskini_hartanah.id_property = properties.id



WHERE properties.property_type = '$id'



AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'



AND properties.property_pricemin >= '$min'



AND properties.property_pricemax <= '$max'







AND properties.dun='$id_dun'











AND properties.id_agensi = '$id_agensi'");



	  



	  $row5 = mysqli_fetch_array($result5 );



	  $num_rows = $row5[0];



	



	  $jumlah = $jumlah + $num_rows;



echo "<td align='center'><a target=frame2 href='" ."topdf_all_belum_terjual_date/". $rowK1['id'] . "/$id_daerah'>" . number_format($num_rows,2) . "</a></td>"; } 







//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";}



echo "<td align='center'><b>" . number_format($jumlah,2) . "</b>&nbsp;</td>";



echo "</tr>";}



echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";







$resultK2 = mysqli_query($link, "SELECT * FROM property_types where id_agensi ='$id_agensi'");



while($rowK2 = mysqli_fetch_array($resultK2))



  {



	  $id=$rowK2['id'];



	  $id_dun = $row['id_dun'];



	  $id_daerah = $row['id_daerah'];



	  $id_agensi = $_SESSION['agensi'];



	  $result6 = mysqli_query($link, "SELECT sum(kemaskini_hartanah.lot_bukanbumi_terkini_terjual)



		FROM kemaskini_hartanah



		JOIN properties ON kemaskini_hartanah.id_property = properties.id



		JOIN dun ON properties.dun = dun.id_dun



		WHERE properties.property_type = '$id'



		AND kemaskini_hartanah.tarikh_kemaskini BETWEEN '$date1' AND '$date2'



		AND properties.daerah='$daerah'



		AND properties.id_agensi = '$id_agensi'");



	



	  $row6 = mysqli_fetch_array($result6);



	  $num_rows = $row6[0];



	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;



	  



echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";}



echo "<td align='center'><strong><font color='#FF0000'>" . number_format($totalKeseluruhan,2) . "</font></strong>&nbsp;</td>";



echo "</tr>";



echo "</table>";



}



*/



 



else{



echo "<table id='testTable' width = 910 align=center border=1 cellpadding=0 cellspacing=0>";



echo "<tr>";



echo "<th bgcolor='#99FF33'>".'BIL'."</th>";



echo "<th bgcolor='#99FF33'>". 'DUN' ."</th>";



while($rowK = mysqli_fetch_array($resultK))



  {



echo "<th bgcolor='#99FF33'>". $rowK['type_detail'] ."</th>";}



echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";



echo "</tr>";



echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "<td colspan='11' align='center'>&nbsp;&nbsp;" . 'Maaf, tiada rekod yang ditemui' . "&nbsp;</td>";



echo "</tr>";



echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";



echo "</table>";



}



?>













