<?php
session_start();
require "includes/database_connect.php";

$user_id = $_SESSION["user_id"] ?? null;

$property_id = isset($_GET["property_id"])
    ? (int)$_GET["property_id"]
    : 0;

if ($property_id <= 0) {
    die("Invalid property selected.");
}

/* Fetch property details */
$stmt = mysqli_prepare(
    $conn,
    "SELECT
        p.*,
        p.id AS property_id,
        p.name AS property_name,
        c.name AS city_name
     FROM properties p
     INNER JOIN cities c ON p.city_id = c.id
     WHERE p.id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $property_id);
mysqli_stmt_execute($stmt);

$result_1 = mysqli_stmt_get_result($stmt);
$property = mysqli_fetch_assoc($result_1);

if (!$property) {
    die("Property not found.");
}

/* Fetch amenities */
$stmt_amenities = mysqli_prepare(
    $conn,
    "SELECT a.*
     FROM amenities a
     INNER JOIN properties_amenities pa
        ON a.id = pa.amenity_id
     WHERE pa.property_id = ?"
);

mysqli_stmt_bind_param(
    $stmt_amenities,
    "i",
    $property_id
);

mysqli_stmt_execute($stmt_amenities);

$result_3 = mysqli_stmt_get_result($stmt_amenities);
$amenities = mysqli_fetch_all($result_3, MYSQLI_ASSOC);

/* Fetch interested users */
$stmt_interested = mysqli_prepare(
    $conn,
    "SELECT *
     FROM interested_users_properties
     WHERE property_id = ?"
);

mysqli_stmt_bind_param(
    $stmt_interested,
    "i",
    $property_id
);

mysqli_stmt_execute($stmt_interested);

$result_4 = mysqli_stmt_get_result($stmt_interested);
$interested_users = mysqli_fetch_all($result_4, MYSQLI_ASSOC);
$interested_users_count = mysqli_num_rows($result_4);

$is_interested = false;

foreach ($interested_users as $interested_user) {
    if (
        $user_id !== null &&
        (int)$interested_user["user_id"] === (int)$user_id
    ) {
        $is_interested = true;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($property["property_name"]); ?> | PG Life
    </title>

    <?php include "includes/head_links.php"; ?>

    <link href="css/property_detail.css" rel="stylesheet">
</head>

<body>

<?php include "includes/header.php"; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb py-2">

        <li class="breadcrumb-item">
            <a href="index.php">Home</a>
        </li>

        <li class="breadcrumb-item">
            <a href="property_list.php?city=<?= urlencode($property["city_name"]); ?>">
                <?= htmlspecialchars($property["city_name"]); ?>
            </a>
        </li>

        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($property["property_name"]); ?>
        </li>

    </ol>
</nav>

<?php
$property_images = glob(
    "img/properties/" . $property["property_id"] . "/*"
);
?>

<?php if (!empty($property_images)): ?>

<div id="property-images" class="carousel slide" data-ride="carousel">

    <ol class="carousel-indicators">

        <?php foreach ($property_images as $index => $property_image): ?>

            <li
                data-target="#property-images"
                data-slide-to="<?= $index; ?>"
                class="<?= $index === 0 ? "active" : ""; ?>"
            ></li>

        <?php endforeach; ?>

    </ol>

    <div class="carousel-inner">

        <?php foreach ($property_images as $index => $property_image): ?>

            <div class="carousel-item <?= $index === 0 ? "active" : ""; ?>">

                <img
                    class="d-block w-100"
                    src="<?= htmlspecialchars($property_image); ?>"
                    alt="Property image"
                >

            </div>

        <?php endforeach; ?>

    </div>

    <a
        class="carousel-control-prev"
        href="#property-images"
        role="button"
        data-slide="prev"
    >
        <span
            class="carousel-control-prev-icon"
            aria-hidden="true"
        ></span>

        <span class="sr-only">Previous</span>
    </a>

    <a
        class="carousel-control-next"
        href="#property-images"
        role="button"
        data-slide="next"
    >
        <span
            class="carousel-control-next-icon"
            aria-hidden="true"
        ></span>

        <span class="sr-only">Next</span>
    </a>

</div>

<?php endif; ?>

<div class="property-summary page-container">

    <div class="row no-gutters justify-content-between">

        <?php
        $total_rating =
            (
                $property["rating_clean"] +
                $property["rating_food"] +
                $property["rating_safety"]
            ) / 3;

        $total_rating = round($total_rating, 1);
        ?>

        <div class="star-container" title="<?= $total_rating; ?>">

            <?php
            $rating = $total_rating;

            for ($i = 0; $i < 5; $i++) {

                if ($rating >= $i + 0.8) {
                    echo '<i class="fas fa-star"></i>';
                } elseif ($rating >= $i + 0.3) {
                    echo '<i class="fas fa-star-half-alt"></i>';
                } else {
                    echo '<i class="far fa-star"></i>';
                }
            }
            ?>

        </div>

        <div class="interested-container">

            <?php if ($is_interested): ?>

                <i class="is-interested-image fas fa-heart"></i>

            <?php else: ?>

                <i class="is-interested-image far fa-heart"></i>

            <?php endif; ?>

            <div class="interested-text">

                <span class="interested-user-count">
                    <?= $interested_users_count; ?>
                </span>

                interested

            </div>

        </div>

    </div>

    <div class="detail-container">

        <div class="property-name">
            <?= htmlspecialchars($property["property_name"]); ?>
        </div>

        <div class="property-address">
            <?= htmlspecialchars($property["address"]); ?>
        </div>

        <div class="property-gender">

            <?php if ($property["gender"] === "male"): ?>

                <img src="img/male.png" alt="Male">

            <?php elseif ($property["gender"] === "female"): ?>

                <img src="img/female.png" alt="Female">

            <?php else: ?>

                <img src="img/unisex.png" alt="Unisex">

            <?php endif; ?>

        </div>

    </div>

    <div class="row no-gutters">

        <div class="rent-container col-6">

            <div class="rent">
                ₹ <?= number_format($property["rent"]); ?>/-
            </div>

            <div class="rent-unit">
                per month
            </div>

        </div>

        <div class="button-container col-6">

            <?php if (!$user_id): ?>

                <button
                    type="button"
                    class="btn btn-primary"
                    data-toggle="modal"
                    data-target="#login-modal"
                >
                    Book Now
                </button>

            <?php else: ?>

                <form action="book_property.php" method="POST">

                    <input
                        type="hidden"
                        name="property_id"
                        value="<?= (int)$property_id; ?>"
                    >

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Book Now
                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</div>

<div class="property-amenities">

    <div class="page-container">

        <h1>Amenities</h1>

        <div class="row justify-content-between">

            <div class="col-md-auto">

                <h5>Building</h5>

                <?php foreach ($amenities as $amenity): ?>

                    <?php if ($amenity["type"] === "Building"): ?>

                        <div class="amenity-container">

                            <img
                                src="img/amenities/<?= htmlspecialchars($amenity["icon"]); ?>.svg"
                                alt=""
                            >

                            <span>
                                <?= htmlspecialchars($amenity["name"]); ?>
                            </span>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <div class="col-md-auto">

                <h5>Common Area</h5>

                <?php foreach ($amenities as $amenity): ?>

                    <?php if ($amenity["type"] === "Common Area"): ?>

                        <div class="amenity-container">

                            <img
                                src="img/amenities/<?= htmlspecialchars($amenity["icon"]); ?>.svg"
                                alt=""
                            >

                            <span>
                                <?= htmlspecialchars($amenity["name"]); ?>
                            </span>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <div class="col-md-auto">

                <h5>Bedroom</h5>

                <?php foreach ($amenities as $amenity): ?>

                    <?php if ($amenity["type"] === "Bedroom"): ?>

                        <div class="amenity-container">

                            <img
                                src="img/amenities/<?= htmlspecialchars($amenity["icon"]); ?>.svg"
                                alt=""
                            >

                            <span>
                                <?= htmlspecialchars($amenity["name"]); ?>
                            </span>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <div class="col-md-auto">

                <h5>Washroom</h5>

                <?php foreach ($amenities as $amenity): ?>

                    <?php if ($amenity["type"] === "Washroom"): ?>

                        <div class="amenity-container">

                            <img
                                src="img/amenities/<?= htmlspecialchars($amenity["icon"]); ?>.svg"
                                alt=""
                            >

                            <span>
                                <?= htmlspecialchars($amenity["name"]); ?>
                            </span>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</div>

<div class="property-about page-container">

    <h1>About the Property</h1>

    <p>
        <?= nl2br(htmlspecialchars($property["description"])); ?>
    </p>

</div>

<div class="property-rating">

    <div class="page-container">

        <h1>Property Rating</h1>

        <div class="row align-items-center justify-content-between">

            <div class="col-md-6">

                <?php
                $rating_items = [
                    [
                        "name" => "Cleanliness",
                        "icon" => "fas fa-broom",
                        "rating" => $property["rating_clean"]
                    ],
                    [
                        "name" => "Food Quality",
                        "icon" => "fas fa-utensils",
                        "rating" => $property["rating_food"]
                    ],
                    [
                        "name" => "Safety",
                        "icon" => "fa fa-lock",
                        "rating" => $property["rating_safety"]
                    ]
                ];
                ?>

                <?php foreach ($rating_items as $rating_item): ?>

                    <div class="rating-criteria row">

                        <div class="col-6">

                            <i class="rating-criteria-icon <?= $rating_item["icon"]; ?>"></i>

                            <span class="rating-criteria-text">
                                <?= $rating_item["name"]; ?>
                            </span>

                        </div>

                        <div
                            class="rating-criteria-star-container col-6"
                            title="<?= $rating_item["rating"]; ?>"
                        >

                            <?php
                            $rating = $rating_item["rating"];

                            for ($i = 0; $i < 5; $i++) {

                                if ($rating >= $i + 0.8) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($rating >= $i + 0.3) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="col-md-4">

                <div class="rating-circle">

                    <div class="total-rating">
                        <?= $total_rating; ?>
                    </div>

                    <div class="rating-circle-star-container">

                        <?php
                        $rating = $total_rating;

                        for ($i = 0; $i < 5; $i++) {

                            if ($rating >= $i + 0.8) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= $i + 0.3) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
include "includes/signup_modal.php";
include "includes/login_modal.php";
include "includes/footer.php";
?>

<script src="js/property_detail.js"></script>

</body>
</html>