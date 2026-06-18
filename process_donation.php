<?php
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $donor_name = $conn->real_escape_string($_POST['donor_name']);
    $food_details = $conn->real_escape_string($_POST['food_details']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $pickup_address = $conn->real_escape_string($_POST['pickup_address']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);

    $sql = "INSERT INTO donations (donor_name, food_details, quantity, pickup_address, contact_number) 
            VALUES ('$donor_name', '$food_details', '$quantity', '$pickup_address', '$contact_number')";

    if ($conn->query($sql) === TRUE) {
        // Redirect with success message
        header("Location: available_food.php?status=success");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    header("Location: donate.php");
    exit();
}
?>
