<?php
$count = count($items);
if($count > 0){
?>
<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			<th width="20px;">Bil</th>
			<th>Kategori Jabatan</th>
			<th width="160px;">Tindakan</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$bil = 1;
			foreach($items as $item):
			?>
			<tr>
				<td><?php echo $bil; $bil++; ?></td>
				<td><?php echo $item->n_kat_jabatan; ?></td>
				<td>
					<a style="font-size:11px;padding:1px 3px;"  class="btn btn-info" href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_kat_jabatan/<?php echo $item->id; ?>">Ubahsuai</a>
					<a style="font-size:11px;padding:1px 3px;"  class="btn btn-danger" id="<?php echo $item->id; ?>" href="">Buang</a>
				</td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>
<?php
}else{
	echo '<div class="alert alert-block">Tiada Kategori Jabatan</div>';
}
?>
<div id="confrim" title="Confrim">
	<p>Adakah anda pasti?</p>
</div>
<div id="msgDialog" title="Message Box">
	<p></p>
</div>
<script type="text/javascript">
$(document).ready(function(){
	var deleteId;
	$('#msgDialog').dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
				document.location.href='<?php echo base_url() ?>index.php/ukt/senarai_kat_jabatan';	
            }
        }
    });
	
	$("#confrim").dialog({
		autoOpen: false,
		height: 160,
		width: 240,
		modal: true,
		buttons:{
			"Batal" : function() {
				$(this).dialog('close');
			},
			"Buang" : function() {
				$(this).dialog('close');
				$.ajax({
					url: '<?php echo base_url(); ?>index.php/ukt/buang_kat_jabatan/' + deleteId,
					success: function( response ) {
						$('#msgDialog > p').html(response);
						$('#msgDialog').dialog().dialog('open');	   
					}
				});
			}
        }
	});
	
	$('.btn-danger').click(function(){
		deleteId = $(this).attr("id");
		$('#confrim').dialog('open');	
		return false;
	});
	
});
</script>