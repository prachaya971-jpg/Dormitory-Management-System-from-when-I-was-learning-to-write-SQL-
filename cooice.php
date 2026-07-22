<?php

    $cooice = mysqli_cooice('localhost','root','','room_information');
    if (mysqli_connect_error($cooice)) {
        echo "Failed to connect";
    }
?>