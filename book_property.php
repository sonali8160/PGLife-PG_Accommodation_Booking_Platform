<?php
session_start();

require "includes/database_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION["user_id"];

$property_id = isset($_POST["property_id"])
    ? (int)$_POST["property_id"]
    : 0;

if ($property_id <= 0) {
    die("Invalid property selected.");
}

/* Check property */
$stmt_property = mysqli_prepare(
    $conn,
    "SELECT id
     FROM properties
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt_property,
    "i",
    $property_id
);

mysqli_stmt_execute($stmt_property);

$property_result = mysqli_stmt_get_result($stmt_property);

if (mysqli_num_rows($property_result) === 0) {
    die("Property not found.");
}

/* Check existing booking */
$stmt_check = mysqli_prepare(
    $conn,
    "SELECT id
     FROM bookings
     WHERE user_id = ?
       AND property_id = ?
       AND status IN ('Pending', 'Confirmed')"
);

mysqli_stmt_bind_param(
    $stmt_check,
    "ii",
    $user_id,
    $property_id
);

mysqli_stmt_execute($stmt_check);

$existing_booking = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($existing_booking) > 0) {

    echo "
        <script>
            alert('You have already booked this property.');
            window.location.href =
                'property_detail.php?property_id={$property_id}';
        </script>
    ";

    exit;
}

/* Insert new booking */
$stmt_insert = mysqli_prepare(
    $conn,
    "INSERT INTO bookings
        (
            user_id,
            property_id,
            booking_date,
            status
        )
     VALUES
        (
            ?,
            ?,
            NOW(),
            'Pending'
        )"
);

mysqli_stmt_bind_param(
    $stmt_insert,
    "ii",
    $user_id,
    $property_id
);

if (mysqli_stmt_execute($stmt_insert)) {

    echo "
        <script>
            alert('Property booked successfully.');
            window.location.href = 'dashboard.php';
        </script>
    ";

} else {

    echo "Booking failed: " . mysqli_error($conn);
}
?>