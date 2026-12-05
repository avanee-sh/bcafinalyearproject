
<?php

$host = $_SERVER['HTTP_HOST'];

if($host == "localhost"){

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "construction"
    );

}else{

    $conn = mysqli_connect(
        "sql100.infinityfree.com",
        "if0_41768611",
        "KTGYmJYs0udqv",
        "if0_41768611_construction"
    );

}

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>