<?php if($id_pbt == '1'){?>
<table style="width:100%">
							<tr>
							<td style="width: 12%"><img src="./assets/img/mbmb_logo.jpeg" alt="some_text" height="75" width="80"></td>
							<td style="width: 88%" style="text-align:justify;text-justify: inter-word;font-family: Arial;"><font size="2">
                            MAJLIS BANDARAYA MELAKA BERSEJARAH (MBMB),<br>
                            Graha Makmur,<br>
                            No.1 Jalan Tun Abdul Razak - Ayer Keroh,<br>
                            Hang Tuah Jaya,<br>
                            75450 Melaka, Malaysia	</tr>
</table>


<?php
}?>



<table style="width:100%;margin-top:0%;">
  <?php
	foreach($notis_a as $nts):
	?>
    <tr>
    <td width="60%" style="text-align: right";><font>Ruj Kami</td>
    <td style="text-align: right";><font>:</td>
    <td style="text-align: left";><font>MBMB/JLP/PEL.00443/<?php echo $nts->no_lesen;?>
    </td>
                    </tr>
                    <tr>
    <td style="text-align: right";><font>Tarikh</td>
    <td style="text-align: right";><font>:</td>
    <td style="text-align: left";><font>
        <?php
        date_default_timezone_set("Asia/Kuala_Lumpur");
        $date = date('d');
        $m = date('m');
        $yr= date('Y');
        if($m == '1'){
            $m2 = "Januari";
        }else if($m == '2'){
            $m2 = "Februari";
        }else if($m == '3'){
            $m2 =  "Mac";
        }else if($m == '4'){
            $m2 =  "April";
        }else if($m == '5'){
            $m2 = "Mei";
        }else if($m == '6'){
            $m2 =  "Jun";
        }else if($m == '7'){
            $m2 =  "Julai";
        }else if($m == '8'){
            $m2 =  "Ogos";
        }else if($m == '9'){
            $m2 =  "September";
        }else if($m == '10'){
            $m2 =  "Oktober";
        }else if($m == '11'){
            $m2 =  "November";
        }else if($m == '12'){
            $m2 =  "Disember";
        }
        echo $date.' '.$m2.' '.$yr;
        //Returns IST?>
    </td>
    </tr>
    <tr>
    <td style="text-align: right";><font></td>
    <td style="text-align: right";><font></td>
    <td style="text-align: left";><font>

  
    <?php
        
        ///chehcking tahun lompat atau tak....ada 29feb ke tak

        $s_leap = (date('L', strtotime("$year-01-01")) ? 'Yes' : 'No');
  
           
  /////////////////////////////////////////////////////////////////////////tutup checking///////////
        
        
        
        $bulan_masihi=date('m');
       // $date_h = '11';
       
       // $hari_masihi=  '11';///date('d');///date('d')-1; //Boleh +-
        $tahun_masihi=date('Y');

        $check_feb_date = $hari_masihi.$bulan_masihi;
        if($s_leap == 'yes'){
            $hari_masihi=  date('d')-1; //Boleh +-
        }else{
            $hari_masihi=  date('d');///date('d')-1; //Boleh +-
        }





        if (($tahun_masihi>1582)||(($tahun_masihi==1582)&&($bulan_masihi>10))||(($tahun_masihi==1582)&&($bulan_masihi==10)&&($hari_masihi>14)))
            {
            $zjd=(int)((1461*($tahun_masihi + 4800 + (int)( ($bulan_masihi-14) /12) ))/4) + (int)((367*($bulan_masihi-2-12*((int)(($bulan_masihi-14)/12))))/12)-(int)((3*(int)(( ($tahun_masihi+4900+(int)(($bulan_masihi-14)/12))/100)))/4)+$hari_masihi-32075;
            }
        else
            {
            $zjd = 367*$tahun_masihi-(int)((7*($tahun_masihi+5001+(int)(($bulan_masihi-9)/7)))/4)+(int)((275*$bulan_masihi)/9)+$hari_masihi+1729777;
            }

        $zl=$zjd-1948440+10632;
        $zn=(int)(($zl-1)/10631);
        $zl=$zl-10631*$zn+354;
        $zj=((int)((10985-$zl)/5316))*((int)((50*$zl)/17719))+((int)($zl/5670))*((int)((43*$zl)/15238));
        $zl=$zl-((int)((30-$zj)/15))*((int)((17719*$zj)/50))-((int)($zj/16))*((int)((15238*$zj)/43))+29;

        $bulan_hijri=(int)((24*$zl)/709);
        $hari_hijri=$zl-(int)((709*$bulan_hijri)/24);
        $hari_hijri_1= $hari_hijri-1;
        $tahun_hijri=30*$zn+$zj-30;

        if($bulan_hijri==1){ $bulan_hijri = "Muharam"; }
        if($bulan_hijri==2){ $bulan_hijri = "Safar"; }
        if($bulan_hijri==3){ $bulan_hijri = "Rabiul Awal"; }
        if($bulan_hijri==4){ $bulan_hijri = "Rabiul Akhir";}
        if($bulan_hijri==5){ $bulan_hijri = "Jamadil Awal";}
        if($bulan_hijri==6){ $bulan_hijri = "Jamadil Akhir";}
        if($bulan_hijri==7){ $bulan_hijri = "Rejab";}
        if($bulan_hijri==8){ $bulan_hijri = "Syaban";}
        if($bulan_hijri==9){ $bulan_hijri = "Ramadhan";}
        if($bulan_hijri==10){ $bulan_hijri = "Syawal";}
        if($bulan_hijri==11){ $bulan_hijri = "Zulkaedah";}
        if($bulan_hijri==12){ $bulan_hijri = "Zulhijah";}

        //PAPARAN OUTPUT
       // if($hari_hijri_1 == '0'){

         //   $hari_hijri_f = $hari_hijri_1+1;
       // }else{
           // $hari_hijri_f = $hari_hijri_1;

       // }
        ///ori takde hujung H ====echo $hari_hijri." ".$bulan_hijri." ".$tahun_hijri;
        echo $hari_hijri." ".$bulan_hijri." ".$tahun_hijri.'H';
        ?>
        <!--hijrah month and year!-->
    </td>
 </tr>
        </table>


<table style="width:100%;margin-top:3%;">
<tr>
<td width="45%" colspan="2"><b>
<font>Pengurus<br>

<?php echo ucwords(strtolower($nts->nama_hotel));?><br>
<?php echo ucwords(strtolower($nts->alamat_lesen));?></b>
</td>
</tr>

<tr>
<td colspan="2"><br>
<b><font>Y.Bhg. Datuk/Tuan/Puan,<br></font><br>
<font><u><?php echo 'TUNTUTAN TUNGGAKAN CAJ WARISAN BAGI'; ?> <?php echo (strtoupper($nts->nama_hotel));?></u></b> <br></font>
</td>
</tr>

<tr>
<td colspan="2">
<font>Dengan segala hormatnya merujuk kepada perkara di atas.<br></font>
</td>
</tr>
<tr>
<td colspan="2" width="5%" style="vertical-align:top;text-align: justify;">
<font>2. &emsp;&emsp;&emsp;Dimaklumkan bahawa Majlis Bandaraya masih belum menerima bayaran caj warisan daripada pihak tuan bagi tahun
<b><?php
//$keyword = "hello, sadasd, sdfgdsfg,sadfsdafsfd, ssdf, sdgdfg";
$t_t = preg_replace('/,([^,]*)$/', ' dan \1', $nts->t_tahun);
echo $t_t;
?></b> dengan anggaran berjumlah <b>RM <?php echo number_format($nts->t_bayar,2);?></b> seperti dilampiran. </font>
</td>
</tr>


<tr>
<td colspan="2" width="5%" style="vertical-align:top;text-align: justify;">
<font>3. &emsp;&emsp;&emsp;Sehubungan dengan itu, kerjasama pihak tuan dipohon untuk menjelaskan bayaran caj warisan tersebut dengan kadar segera bagi mengelakkan
    tindakan diambil ke atas pihak tuan seperti yang diperuntukkan di bawah Undang-Undang Kecil Hotel (MBMB) 2012. Sekiranya pihak tuan gagal
    atau enggan mematuhi arahan notis ini, tindakan undang-undang akan dikenakan ke atas premis tuan seperti mana yang diperuntukkan tanpa sebarang
    notis. <b>(Sekiranya bayaran telah jelas, sila abaikan notis ini)</b><br><br></font><br>
</td>
</tr>


<tr>
<td colspan="2" width="5%" style="vertical-align:top;text-align: justify;">
<font>4. &emsp;&emsp;&emsp;Sebarang pertanyaan lanjut boleh dirujuk kepada pegawai kami iaitu <?php echo $tetapan_surat->nama_pic;?> di talian <?php echo $tetapan_surat->no_tel_pic;?>.
    Segala kerjasama daripada pihak tuan amatlah dihargai.
<br><br><br>
Sekian, Terima Kasih.<br><br>

<font><b>"MELAKAKU MAJU JAYA, RAKYAT BAHAGIA, MENGGAMIT DUNIA"<br>
"BIJAK LAKSANA TUAH, BERANI LAKSANA JEBAT"<br>
"MALAYSIA MADANI"<br>
"SEJAHTERAKAN BANDARAYAKU"

<br><br>
Saya yang menjalankan amanah,
<br><br><br><br>
<b><?php echo $tetapan_surat->nama_pengarah;?></b>
<br>Pengarah Pelesenan dan Pembangunan Perniagaan
<br>b.p Datuk Bandaraya
<br>Majlis Bandaraya Melaka Bersejarah<br><br></font><br>
</td>

</tr>



<tr>
<td width="5%" style="vertical-align:top;">
<font><b>s.k </b><br></font><br>
</td>
<td width="95%" style="vertical-align:top;">
<font>
<b>1. Setiausaha Bandaraya MBMB<br>
2. Pengarah Kewangan MBMB
<br>3. Pengarah Penguatkuasaan
<br>4. Penasihat Undang-undang MBMB</b>
<font>
</font>
</td>
</tr>
<tr>
<td colspan="2" style="text-align:center;">
<font style="font-style:italic;"><br><b>(Surat ini adalah cetakan komputer dan tidak memerlukan tandatangan)</b></font>
</td>
</tr>
 <?php
					endforeach;
				?>
</table>

<div style="page-break-after:always;page-break-before:always;">
<br><br><font><b><u>LAMPIRAN</></b></font>
<br><br>
<table border="1" cellpadding='3' cellspacing='0'>
<tr>
<td style="text-align:center;"><b>BIL</b></td>
<td style="text-align:center;"><b>TAHUN</b></td>
<td style="text-align:center;"><b>JUMLAH BILIK</b></td>
<td style="text-align:center;"><b>JUMLAH TUNGGAKAN CAJ WARISAN (RM)</b></td>
</tr>
  <?php
  $n = '1';
  $t_total = '0';
	foreach($notis as $ns):
	?>
    <tr>
    <td width="10%" style="text-align:center;">
    <?php echo $n++;?>
    </td>
    <td width="30%" style="text-align:center;">
    <?php echo $ns->tahun;?>

    </td>
    <td width="30%" style="text-align:center;">
    <?php echo $ns->jum_bilik;?>

    </td>
    <td width="30%" style="text-align:center;">
    RM <?php echo number_format($ns->t_bayar,2);?>
    <?php $t_total =  $t_total+$ns->t_bayar;?>
    </td>
    </tr>
    <?php
					endforeach;
				?>
                    <tr>
                        <td colspan ='3' style="text-align:center;"><b>JUMLAH KESELURUHAN</b></td>
                        <td style="text-align:center;"><b>RM <?php echo number_format($t_total,2);?></b></td>
                    </tr>

    </table>
                </div>
