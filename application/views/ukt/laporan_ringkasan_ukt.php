<script>

function required()  

{  

var empt = document.forms["form1"]["min"].value;  

if (empt == "0")  

{  

alert("Sila isi harga");  

return false;  

} 

var empt = document.forms["form1"]["max"].value;  

if (empt == "0")  

{  

alert("Sila isi harga");  

return false;  

}   

} 

</script>

<script type="text/javascript">

$(document).ready(function(){  

	$("#daerah").change(function(){

	    var parlimen = $("#daerah").val();

		$.ajax({

			url: "<?php
$CI =& get_instance();
$link = $CI->db->conn_id; echo base_url(); ?>main/cbx_parlimen/" + parlimen,

			

			type: 'POST',

			success: function(msg){

				$("#parlimen").html(msg);

			}

		});

	});  

   $("#parlimen").change(function(){

	   

	    var dun = $("#parlimen").val();

		$.ajax({

			url: "<?php echo base_url(); ?>main/cbx_dun/" + dun,

			type: 'POST',

			success: function(msg){

				$("#dun").html(msg);

			}

		});

	});

	

   

});

</script>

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





<script type="text/javascript">

$(function() {

$("#date1").datepicker({ 
dateFormat: "yy-mm-dd",
timeFormat: "00:00:00",
changeYear: true, 
changeMonth: true  }).val()

               });

   </script>

 <script type="text/javascript">

$(function() {

$("#date2").datepicker({ 
dateFormat: "yy-mm-dd",
timeFormat: "24:00:00",
changeYear: true, 
changeMonth: true  }).val()

               });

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



$result = mysqli_query($link, "SELECT * from bayaran_resit
join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
where bayaran_resit.status_resit <> 2
group by bayaran_bulan.tahun order by bayaran_bulan.tahun");

			

$n=1;

$totalKeseluruhan = 0;
$totalKeseluruhan_60 =0;
$resultK = mysqli_query($link, "SELECT id,nama_singkat from jabatan where kat_jabatan=1 order by rank asc");

if(!isset($_POST['Submit'])){

echo "<table id='testTable' width = 910 align=center border=1 cellpadding=0 cellspacing=0>";
echo "<tr>";
//setlocale(LC_ALL,"malay");
//$month=iconv("ISO-8859-9","UTF-8",strftime('%d %B %Y'));
//$month=iconv("ISO-8859-9","UTF-8",strftime('%B'));
                       
date_default_timezone_set("Asia/Kuala_Lumpur");
$month = date('m'); //Returns IST

if($month == '01')
{$month = 'januari';
}
elseif($month == '02')
{$month = 'februari';}
elseif($month == '03')
{$month = 'mac';}
elseif($month == '04')
{$month = 'april';}
elseif($month == '05')
{$month = 'mei';}
elseif($month == '06')
{$month = 'jun';}
elseif($month == '07')
{$month = 'julai';}
elseif($month == '08')
{$month = 'ogos';}
elseif($month == '09')
{$month = 'september';}
elseif($month == '10')
{$month = 'oktober';}
elseif($month == '11')
{$month = 'november';}
elseif($month == '12')
{$month = 'disember';}

$day=iconv("ISO-8859-9","UTF-8",strftime('%d'));
$year=iconv("ISO-8859-9","UTF-8",strftime('%Y'));



	
echo "<td align='center' colspan='7'><br><font size='5' style='font-weight: bold;'>LAPORAN KUTIPAN CAJ WARISAN KERAJAAN NEGERI MELAKA&nbsp<br>
SEHINGGA&nbsp".$day."&nbsp".strtoupper($month)."&nbsp".$year."</font></br></br></td>" ;
echo "<tr>";

echo "<th bgcolor='#99FF33'>".'BIL'."</th>";

echo "<th bgcolor='#99FF33'>". 'TAHUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33'>". $rowK['nama_singkat'] ."</th>";}

echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";

echo "</tr>";

while($row = mysqli_fetch_array($result))

  {

$resultK1 = mysqli_query($link, "SELECT id from jabatan where kat_jabatan=1 order by rank asc");

//coding for count total permohonan mengikut jenis bantuan





echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='center'>" . $n++ . "&nbsp;</td>";

echo "<td>&nbsp;&nbsp;Jumlah Kutipan Tahun " . $row['tahun'] . "&nbsp;</td>";

$jumlah=0;

while($rowK1 = mysqli_fetch_array($resultK1))

  {

	  $tahun=$row['tahun'];
	  $id_pbt = $rowK1['id'];
	 

		//coding dari mun ////

		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));

		//$row04 = mysqli_fetch_array($query04);

		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;


		//result keluarkan bayaran
	  $result1 = mysqli_query($link, "select sum(bayaran)
				from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  left join hotels on bayaran_bulan.id_hotel=hotels.id
	  where bayaran_bulan.tahun=$tahun and bayaran_resit.id_pbt=$id_pbt
	  and bayaran_resit.status_resit <> 2
		and bayaran_resit.status_resit <> 3
		and bayaran_bulan.status_bayaran <> 2
		and hotels.status_hotel <> 3

		");

	  $row1 = mysqli_fetch_array($result1 );
	  $num_rows = $row1[0];

	  $jumlah = $jumlah + $num_rows;

//echo "<td align='center'><a target=frame2 title='Sila Klik' href='" ."topdf_terjual_bukanbumi_all/". $rowK1['id'] . "/$id_dun'>" . $num_rows . " </a></td>";  
echo "<td align='center'>" . number_format($num_rows,2) . " </a></td>";  
 


}

//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";}

echo "<td align='center'><b>" . number_format($jumlah,2) . "</b>&nbsp;</td>";

echo "</tr>";}
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";
echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Kutipan Terkumpul</strong>&nbsp;&nbsp;&nbsp;</td>";
$resultK2 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 order by rank asc");

while($rowK2 = mysqli_fetch_array($resultK2))

  {

	  $id_pbt=$rowK2['id'];

	  $result2 = mysqli_query($link, "select sum(bayaran)
				from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  left join hotels on bayaran_bulan.id_hotel=hotels.id
	  where bayaran_resit.id_pbt=$id_pbt
	  and bayaran_resit.status_resit <> 2
		and bayaran_resit.status_resit <> 3
		and bayaran_bulan.status_bayaran <> 2
		and hotels.status_hotel <> 3
		");

	  $row2 = mysqli_fetch_array($result2);

	  $num_rows = $row2[0];
	  $total_60 = $num_rows *60/100;
	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;
		
	  

echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";
}
echo "<td align='center'><strong><font>" . number_format($totalKeseluruhan,2) . "</font></strong>&nbsp;</td>";
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";
echo "<td align='right' colspan='2' bgcolor='#99FF33'>&nbsp;<strong>Bahagian Kerajaan Negeri (60%)</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK3 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 order by rank asc");

while($rowK3 = mysqli_fetch_array($resultK3))

  {

	  $id_pbt=$rowK3['id'];

	  $result3 = mysqli_query($link, "select sum(bayaran) from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  where bayaran_resit.id_pbt=$id_pbt and bayaran_resit.status_resit <> 2
	  and bayaran_resit.status_resit <> 3
	  and bayaran_bulan.status_bayaran <> 2");

	  $row3 = mysqli_fetch_array($result3);

	  $num_rows = $row3[0];
	  $total_60 = $num_rows *60/100;
	  $totalKeseluruhan_60 = $totalKeseluruhan_60 +  $num_rows *60/100;
	  

echo "<td align='center' bgcolor='#99FF33'><strong>" . number_format($total_60,2) . "</strong>&nbsp;</td>";
}

echo "<td align='center' bgcolor='#99FF33'><strong><font>" . number_format($totalKeseluruhan_60,2) . "</font></strong>&nbsp;</td>";

echo "</tr>";


echo "<BR>";echo "<BR>";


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
$resultK = mysqli_query($link, "SELECT id,nama_singkat from jabatan where kat_jabatan=1 order by rank asc");
echo "<tr>";
echo "<td align='center' colspan='7'><br><br>LAPORAN PRESTASI PEMBAYARAN PBT KEPADA KERAJAAN NEGERI MELAKA&nbsp<br></td>";


echo "<tr>";

echo "<th bgcolor='#99FF33'>".'BIL'."</th>";

echo "<th bgcolor='#99FF33'>". 'TAHUN' ."</th>";

while($rowK = mysqli_fetch_array($resultK))

  {

echo "<th bgcolor='#99FF33'>". $rowK['nama_singkat'] ."</th>";}

echo "<th bgcolor='#99FF33'>". 'JUMLAH' ."</th>";

echo "</tr>";


$resultT = mysqli_query($link, "SELECT * from kunci_kn group by year(tarikh_bayar)");
while($rowT = mysqli_fetch_array($resultT))

  {

$resultK1 = mysqli_query($link, "SELECT id from jabatan where kat_jabatan=1 order by rank asc");

//coding for count total permohonan mengikut jenis bantuan


echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#ECE5B6'; onMouseOut=this.bgColor='#FFFFFF';>";

echo "<td align='center'>" . $n++ . "&nbsp;</td>";

//guna echo ni jika nak convert tarikh bayar kepada tahun sahaja.
echo "<td>&nbsp;&nbsp;Jumlah Bayaran PBT Tahun " .date('Y',strtotime(str_replace('-','/',$rowT['tarikh_bayar']))). "&nbsp;</td>";
//echo "<td>&nbsp;&nbsp;Jumlah Bayaran Tahun " . $row['tahun'] . "&nbsp;</td>";




$jumlah=0;

while($rowK1 = mysqli_fetch_array($resultK1))

  {

		
		$id_pbt = $rowK1['id'];
		$tahun_tarikh_bayar = $rowT['tarikh_bayar'];
		$tahun = date("Y", strtotime($tahun_tarikh_bayar));

		//coding dari mun ////

		//  $query04 = mysqli_query($link, "select sum(total_bank_in) from slip_bank_pzm where no_slip_bank='$no_slip_bank'") or die(mysqli_error($link));

		//$row04 = mysqli_fetch_array($query04);

		//$bayaran_rm_04 = $row04[0] + $bayaran_rm_04;


		//result keluarkan bayaran
	  $result1 = mysqli_query($link, "select sum(jumlah) from kn_bayaran
	 join kunci_kn on kn_bayaran.id_kunci_kn = kunci_kn.id 
	  where YEAR(kunci_kn.tarikh_bayar)=$tahun and kunci_kn.id_pbt=$id_pbt
	  ");

	  $row1 = mysqli_fetch_array($result1 );
	  $num_rows = $row1[0];

	  $jumlah = $jumlah + $num_rows;

//echo "<td align='center'><a target=frame2 title='Sila Klik' href='" ."topdf_terjual_bukanbumi_all/". $rowK1['id'] . "/$id_dun'>" . $num_rows . " </a></td>";  
echo "<td align='center'>" . number_format($num_rows,2) . " </a></td>";  
 


}

//echo "<td align='center'><a target=_blank href=cetaklaporan_keturunanAsnaf_daerah.php?id=$id&daerah=$id_daerah>" . $num_rows . "</a></td>";}

echo "<td align='center'><b>" . number_format($jumlah,2) . "</b>&nbsp;</td>";

echo "</tr>";}
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";
echo "<td align='right' colspan='2'>&nbsp;<strong>Jumlah Bayaran Keseluruhan</strong>&nbsp;&nbsp;&nbsp;</td>";
$resultK2 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 order by rank asc");

while($rowK2 = mysqli_fetch_array($resultK2))

  {

	  $id_pbt=$rowK2['id'];

	  $result2 = mysqli_query($link, "select sum(jumlah) from kn_bayaran
	 join kunci_kn on kn_bayaran.id_kunci_kn = kunci_kn.id 
	  where kunci_kn.id_pbt=$id_pbt");

	  $row2 = mysqli_fetch_array($result2);
	  

	  $num_rows = $row2[0];
	  $total_60 = $num_rows *60/100;
	  $totalKeseluruhan = $totalKeseluruhan + $num_rows;
		
	  

echo "<td align='center'><strong>" . number_format($num_rows,2) . "</strong>&nbsp;</td>";
}
echo "<td align='center'><strong><font>" . number_format($totalKeseluruhan,2) . "</font></strong>&nbsp;</td>";
echo "<tr bgcolor=#FFFFFF onMouseOver=this.bgColor='#F5A9A9'; onMouseOut=this.bgColor='#FFFFFF';>";
echo "<td align='right' colspan='2' bgcolor='#99FF33'>&nbsp;<strong>Jumlah Tunggakan PBT Kepada KN</strong>&nbsp;&nbsp;&nbsp;</td>";

$resultK3 = mysqli_query($link, "select * from jabatan where kat_jabatan=1 order by rank asc");

while($rowK3 = mysqli_fetch_array($resultK3))

  {

	  $id_pbt=$rowK3['id'];

	  $result3 = mysqli_query($link, "select sum(jumlah) from kn_bayaran
	 join kunci_kn on kn_bayaran.id_kunci_kn = kunci_kn.id 
	  where kunci_kn.id_pbt=$id_pbt");

	  $row3 = mysqli_fetch_array($result3);
	  
	  
	  
	  $result4 = mysqli_query($link, "select sum(bayaran) from bayaran_resit
	  join bayaran_bulan on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id
	  where bayaran_resit.id_pbt=$id_pbt and bayaran_resit.status_resit <> 2
	  and bayaran_resit.status_resit <> 3
	  and bayaran_bulan.status_bayaran <> 2");

	  $row4 = mysqli_fetch_array($result4);
	  
	  $num_rows4 = $row4[0];
	  $num_rows3 = $row3[0];
	  $total_60 = $num_rows3 *60/100;
	$totalKeseluruhan_60 = $totalKeseluruhan_60 +  $num_rows4 *60/100;
	  
	$total_60 = $num_rows4 *60/100;
	$tungggakan = $total_60 - $num_rows3;
	
	$total_Keseluruhan = $totalKeseluruhan_60 - $totalKeseluruhan;
	
	
	  
echo "<td align='center' bgcolor='#99FF33'><strong>" . number_format($tungggakan,2). "</strong>&nbsp;</td>";
}

echo "<td align='center' bgcolor='#99FF33'><strong><font>" . number_format($total_Keseluruhan,2) . "</font></strong>&nbsp;</td>";

echo "</tr>";

echo "</table>";


}

?>






