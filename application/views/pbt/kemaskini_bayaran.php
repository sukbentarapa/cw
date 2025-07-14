<!--<script src="<?php echo base_url(); ?>assets/js/jquery-3.6.0.min.js"></script>!-->



<style>







.modal-backdrop {



     background-color: rgba(0,0,0,.0001) !important;



}



.modal-body {



    max-height:520px; 



    overflow-y: auto;



}



</style>





         



		<form class="my_form">







    <table width="100%" height="100%" align="center" style="margin-top:0%;margin-bottom:-1.5%;margin-top:-4%;background-color:#FFFFFF;">

<?php foreach($bils as $bil): ?>

	<tr>



		<td style='padding:30px'>



		<div class="alert alert-success hide">KEMASKINI BERJAYA</div>







		<div class="alert alert-inputresit hide">Sila Isikan Resit</div>



		<font color="red" size="5">* </font><font>Resit </font><br>

		

		<input type="text" name="resit" class="input span10" id="resit" value="<?php echo $bil->resit;?>" readonly>

		

	

		</div>

		<br>

		

		

		<div class="alert alert-inputresit hide">No Resit PBT</div>

		<font>No Resit PBT</font><br>

		

		<input type="text" name="resit_pbt" class="input span10" id="resit_pbt" value="<?php echo $bil->resit_pbt;?>">

	

		

		

		</div>

			<br>

		<div class="alert alert-inputresit hide">Jumlah Perlu Bayaran</div>

		<font color="red" size="5">* </font><font>Jumlah Perlu Bayaran</font><br>

		

		<input type="text" name="jum_perlu_bayar" class="input span10" id="jum_perlu_bayar" value="<?php echo $bil->jum_perlu_bayar;?>" readonly>

	

		

	

		</div>

		<br>

		<div class="alert alert-inputresit hide">Jumlah Bayaran Dibuat</div>

		<font color="red" size="5">* </font><font>Jumlah Bayaran Dibuat</font><br>

	

		<input type="text" name="bayaran" class="input span10" id="bayaran" value="<?php echo $bil->bayaran;?>">

	

		

	

		</div>



		<br>

		<div class="alert alert-inputresit hide">Tarikh Bayaran</div>

		<font color="red" size="5">* </font><font>Tarikh Bayaran</font><br>

		

		<input name="tarikh_bayaran" id="tarikh_bayaran" class="input span10" type="date" value="<?php echo $bil->tarikh_bayaran;?>">

	

		

	

		</div>

		

		

		

		

		
		<br>


		<div class="alert alert-inputpingat hide">Status Resit</div>



		<font>Status Resit </font>

				



		<font face="" color="white" size="4">Status Resit</font><br><select name="status_resit" id="status_resit" class="input span9">



				<option value="">Sila Pilih</option>



				<?php foreach($status as $sta): 



					if($bil->status_resit == $sta->id){



					?>



					<option selected="selected" value="<?php echo $sta->id; ?>"><?php echo $sta->nama_bil; ?></option>



					<?php



					}else{



					?>



					<option value="<?php echo $sta->id; ?>"><?php echo $sta->nama_bil; ?></option>



					<?php



					}



				endforeach;



				?>



			</select>

<?php endforeach;?>

			<br>


		<div class="alert alert-inputresit hide">Catatan</div>

	<font>Catatan</font><br>

		

		<textarea name="catatan" id="catatan" class="input span10" type="text"><?php echo $bil->catatan;?></textarea>

	

		<input name="tahun" id="tahun" class="input span10" type="hidden" value="<?php echo $bil->tahun;?>">

	<input name="bulan" id="bulan" class="input span10" type="hidden" value="<?php echo $bil->bulan;?>">

	<input name="id_hotel" id="id_hotel" class="input span10" type="hidden" value="<?php echo $bil->id_hotel;?>">

	<input name="b_id" id="b_id" class="input span10" type="hidden" value="<?php echo $bil->b_id;?>">

	

		</div>

		<br>





		 <input type="submit" name="submit" id="<?php echo $id_bayar;?>" value="KEMASKINI" class="submit_form_btn btn btn-primary">







		</td>



	</tr>



</table>



 </form>   


 <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>!-->
<!--
<script>



jQuery( document ).ready( function( $ ) {



    $( '.submit_form_btnssssss' ).on( 'click', function( evt ) {




        evt.preventDefault();



        var id_bayar = $( this ).attr( "id" );



        	//alert(id_bayar);



        



        // Serialize the entire form, which includes the action


        var serialized = $('.my_form').serialize();

	

        $.ajax( {



            url: "<?php echo base_url(); ?>index.php/pbt/kemaskini_byr/" + id_bayar,



            method: 'POST',



            data: serialized, // This is where our serialized data is



        } ).done( function( result ){



			//$('.alert-success').show();



			setTimeout(function () {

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

            //$('.alert-success').hide();



            //window.location.href = "<?php echo base_url(); ?>main/kemaskini_ahli/"+ Id;



        }, 2000);



          



        } );



    



    



      } );



    



} );



</script>

!-->






<script>

   //form Submit
   $("form").submit(function(evt){   


	////SET TIME OUT MODAL HIDE SEBELUM KUAR AWAL ALAERT////
	setTimeout(function() {
  		$('#commonModal').modal('hide'); 
		}, 1500);
	////TUTUP SET TIME OUT MODAL HIDE SEBELUM KUAR AWAL ALAERT////

	 
      evt.preventDefault();
      var formData = new FormData($(this)[0]);
      var id_bayar = <?php echo $id_bayar;?>;


      $.ajax({
          url: "<?php echo base_url(); ?>index.php/pbt/kemaskini_byr/" + id_bayar,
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

