<?php
include "db.php";

if (isset($_POST['name'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    if (!empty($_POST['car_type'])) {
        $car_type = implode(",", $_POST['car_type']);
    } else {
        $car_type = "";
    }

    $query = "INSERT INTO enquiries (name, phone, email, address, car_type)
              VALUES ('$name', '$phone', '$email', '$address', '$car_type')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Form submitted successfully";
    } else {
        echo "Something went wrong";
    }
}
?>
