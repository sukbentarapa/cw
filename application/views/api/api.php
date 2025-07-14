
<?php

// Encode data// RFC4627-compliant header

header('Content-type: application/json');

if(isset($response)) {

	

echo json_encode($response,JSON_PRETTY_PRINT);

}

else

echo json_encode(array('error' => true));

	

?>



