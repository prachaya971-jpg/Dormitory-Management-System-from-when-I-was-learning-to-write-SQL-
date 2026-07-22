<?php include 'cooice.php'; ?> 
<?php
    //print_r($post); 
    $Room_number = $post["Room_number"];
    $Room_price = $post["Room_price"];
    $Type_code = $post["Type_code"];

    mysqli_query($cooice, "INSERT INTO room_information (Room_number,Room_price,Type_code)
                            VALUES ('$Room_number','$Room_price','$Type_code')");
    
  

?>