
<style>



.modal-backdrop {

     background-color: rgba(0,0,0,.0001) !important;

}

.modal-body {

    max-height:520px; 

    overflow-y: auto;

}

</style>

<form>
<div class="alert alert-inputresit hide">Catatan</div>
	<font>Catatan</font><br>
		
		<textarea name="catatan" id="catatan" cols="6" class="input span20" type="text"></textarea>
	
		<input name="tahun" id="tahun" class="input span10" type="hidden" value="<?php echo $tahun;?>">
	<input name="id_hotel" id="id_hotel" class="input span10" type="hidden" value="<?php echo $id_hotel;?>">
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Lampiran</label>
			<div class="controls">
				<input type="file" name="userfile" size="20" />
				<input type="hidden" name="no_upload" value="<?php echo $item->lampiran; ?>" id="no_upload" readonly />	
					<a title="MUATNAIK" href="<?php echo base_url(); ?>./lampiran/<?php echo $item->lampiran; ?>"><?php echo $item->lampiran; ?></a>
			</div>
		</div>
		<br>


		 <input type="submit" name="submit" id="<?php echo $id_hotel;?>" value="KEMASKINI" class="submit_form_btn btn btn-primary">
</form>

<script>

   //form Submit
   $("form").submit(function(evt){   

      evt.preventDefault();
      var formData = new FormData($(this)[0]);

      $.ajax({
          url: "<?php echo base_url(); ?>index.php/pbt/add_byr_null/",
          type: 'POST',
          data: formData,
          async: false,
          cache: false,
          contentType: false,
          enctype: 'multipart/form-data',
          processData: false,
          success: function (response) {
			

			//kalau nak pakai set time on ni.........////
			///setTimeout(function () {

						swal({backdrop:true,
    					allowOutsideClick: false,
    					title:"BERJAYA",
    					text:"KEMASKINI BERJAYA",
    					type:"success",
    					showCancelButton: 0,
    					confirmButtonText: "OK",
         				}, function(){   
					//history.go(0);
					window.location.reload();
             				//window.location.href = "<?php echo base_url(); ?>index.php/pbt/laporan_hotel/";
					
            
      });

       



        //}, 2000);

			 
			 
			 
			 
          }
		  
		
       });

       return false;

    });

</script>