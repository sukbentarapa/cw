
<?php $attributes = array('id' => 'edit_property');

echo form_open('pbt/senarai_jana_notis' , $attributes); ?>

					   						    <center>

<table width='100%' style="margin-top:12px;" align="center">
<tr>

                    <td style="padding-top: 0px;" width="60%">
                    <center>Hotel:
                    <select class="input span6" name="nama_hotel" id="nama_hotel">
                    <option value="">Pilih Hotel</option>
                    <?php
                    foreach($hotels as $hotel):
                    ?>
                    <option value="<?php echo $hotel->id; ?>" <?php if(isset($id_hotel) and $id_hotel==$hotel->id){ echo "selected"; }  ?>><?php echo $hotel->nama_hotel; ?></option>
                    <?php
                    endforeach;
                    ?>
                    </select>
                    </td>


                                    <td style="padding-top: 0px;" width="20%">

                                    <center>Tahun:
                                    <select class="input span8" name="tahun" id="tahun" onchange="">
                                    <option value="">Pilih Tahun</option>
                                    <?php
                                    foreach($tahuns as $tahun1):
                                    ?>

                                    <option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>

                                    <?php
                                    endforeach;
                                    ?>
                                    </select>
                                    </td>



                                    <td style="padding-top: 0px;" width="20%">


									<input class="input span8 btn btn-primary" type="submit" name="SearchSubmit" value="CARI">
                                    </td>
								</center>





							</table>
<br>
<hr>
							</center>

<?php echo form_close(); ?>



<html>

	<head>

		<title>Untitled Template</title>

		<style type="text/css">

			div.scrollbar {

				height: 600px;

				overflow: auto;

				border: solid 1px #E6E6E6;

				padding: 5px;
				width:1300px;

			}

		</style>

	</head>
    <?php if(empty($_POST)){?>
	<body>
    <table id="example" class="table table-striped table-bordered" style="width:99.9%">
        <thead>
            <tr>
            <th width="30px;"><center>Bil</center></th>
			<!--<th>Bulan</th>!-->
			<th width="70px;"><center>Nama Hotel</center></th>
			<th width="70px;"><center>Tarikh Jana</center></th>
			<th width="50px;" ><center>Jumlah Notis</center></th>
			<th width="50px;" ><center>Papar</center></th>
            </tr>
        </thead>
        <tbody>



<?php $bil = 1;?>
 <?php foreach($items_all as $item_a): ?>
 <tr>
    <td><center><?php echo $bil; $bil++; ?></center></td>
				<td width="50px;"><center><?php echo $item_a->nama_hotel; ?></center></td>
				<td width="20px;"><center><?php echo $item_a->tarikh_jana; ?></center></td>
				<td width="20px;"><center><?php echo $item_a->jum; ?></center></td>
                <td>
				<center>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/cron/muat_turun_notis/<?php echo $item_a->link; ?>/<?php echo $item_a->jenis_notis; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px"></a>
				</center>
				</td>



		</tr>


		<?php
		endforeach;
		?></div>

        </tbody>

    </table>

<?php
}else{
?>

<table id="example2" class="table table-striped table-bordered" style="width:99.9%">
        <thead>
            <tr>
            <th width="30px;"><center>Bil</center></th>
			<!--<th>Bulan</th>!-->
			<th width="70px;"><center>Nama Hotel</center></th>
			<th width="70px;"><center>Tarikh Jana</center></th>
			<th width="50px;" ><center>Jumlah Notis</center></th>
			<th width="50px;" ><center>Papar</center></th>
            </tr>
        </thead>
        <tbody>



<?php $bil = 1;?>
 <?php foreach($items as $item): ?>
 <tr>
    <td><center><?php echo $bil; $bil++; ?></center></td>
				<td width="50px;"><center><?php echo $item->nama_hotel; ?></center></td>
				<td width="20px;"><center><?php echo $item->tarikh_jana; ?></center></td>
				<td width="20px;"><center><?php echo $item->jum; ?></center></td>
                <td>
				<center>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/cron/muat_turun_notis/<?php echo $item->link; ?>/<?php echo $item->jenis_notis; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px"></a>
				</center>
				</td>



		</tr>


		<?php
		endforeach;
		?></div>

        </tbody>

    </table>




<?php
}
?>



</html>
	</tbody>
</table>




<script type="text/javascript">
$(document).ready(function(){
		$( "#tarikh_kunci" ).datepicker({
dateFormat: 'yy-mm-dd',
  changeMonth: true,
      changeYear: true
 });
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });
});
</script>
<!--datatable!-->
<link rel="stylesheet" href="<?php echo base_url(); ?>datatable/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>datatable/css/buttons.dataTables.min.css">

<!--tutup datatable !-->

<!--script datable !-->

<script src="<?php echo base_url(); ?>assets/adminlte1/dist/js/demo.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/buttons.flash.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/jszip.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/pdfmake.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/vfs_fonts.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>datatable/js/dataTables.rowsGroup.js"></script>

<!--script datable !-->
<script src="<?php echo base_url(); ?>datepicker/js/jquery-ui.js"></script>
<script>

$(document).ready(function () {

$('#example').DataTable({

"scrollX": true,

 //"searching": false,

});

$('.dataTables_length').addClass('bs-select');

});

</script>
<script>

$(document).ready(function () {

$('#example2').DataTable({

"scrollX": true,

 //"searching": false,

});

$('.dataTables_length').addClass('bs-select');

});

</script>
