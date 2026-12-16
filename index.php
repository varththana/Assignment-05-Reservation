<?php

$hotel = "";
$room = "";
$customer = "";
$board = "";

$total = 0;
$result = false;
$error = "";

$roomRates = array(
    "Riverside Hotel" => array(
        "Standard Double" => 7500,
        "Deluxe Twin Room" => 8500,
        "Executive Suite" => 10000
    ),

    "Lagoon View Hotel" => array(
        "Standard Double" => 8500,
        "Deluxe Twin Room" => 10000,
        "Executive Suite" => 12500
    ),

    "Nature Villa" => array(
        "Standard Double" => 10000,
        "Deluxe Twin Room" => 12500,
        "Executive Suite" => 15000
    ),

    "Beach Resort" => array(
        "Standard Double" => 12500,
        "Deluxe Twin Room" => 15000,
        "Executive Suite" => 20000
    )
);

$activityRates = array(
    "Spa" => 5000,
    "Cycling" => 400,
    "Swimming" => 1000,
    "Gym" => 850
);

if (isset($_POST['reserve'])) {

    $customer = $_POST['customer'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    $hotel = $_POST['hotel'];
    $room = $_POST['room'];
    $board = $_POST['board'];

    $startDate = strtotime($checkin);
    $endDate = strtotime($checkout);

    if (trim($customer) == "") {

        $error = "Enter customer name.";

    } elseif (!isset($roomRates[$hotel][$room])) {

        $error = "Invalid hotel or room type.";

    } elseif ($startDate === false || $endDate === false) {

        $error = "Enter valid dates.";

    } elseif ($endDate <= $startDate) {

        $error = "Check-out date must be after check-in date.";

    } elseif ($board != "Full Board" && $board != "Half Board") {

        $error = "Select board type.";

    } else {

        // Calculate number of days

        $days = ($endDate - $startDate) / (60 * 60 * 24);

        // Calculate room charge

        $roomCharge = $roomRates[$hotel][$room] * $days;

        // Calculate board charge

        if ($board == "Full Board") {
            $boardCharge = 3500;
        } else {
            $boardCharge = 0;
        }

        // Calculate activity charges

        $activityTotal = 0;
        $selectedActivities = array();

        if (isset($_POST['activities'])) {

            foreach ($_POST['activities'] as $activity) {

                $hours = intval($_POST['hours'][$activity] ?? 0);

                if (isset($activityRates[$activity]) && $hours > 0) {

                    $charge = $activityRates[$activity] * $hours;

                    $activityTotal = $activityTotal + $charge;

                    $selectedActivities[$activity] = array(
                        "hours" => $hours,
                        "charge" => $charge
                    );

                } else {

                    $error = "Enter valid activity hours.";
                    break;
                }
            }
        }

        // Calculate total

        if ($error == "") {

            $total = $roomCharge + $boardCharge + $activityTotal;

            $result = true;
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Hotel Reservation</title>

    <style>

        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .container {
            width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border: 1px solid black;
        }

        h2 {
            text-align: center;
        }

        input, select {
            margin: 5px;
            padding: 5px;
        }

        button {
            padding: 8px 20px;
            cursor: pointer;
        }

        .receipt {
            margin-top: 25px;
            padding: 15px;
            border: 1px solid black;
        }

        .error {
            color: red;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Hotel Reservation Form</h2>

    <form method="POST">

        Customer Name:

        <input type="text" name="customer" required>

        <br><br>

        Check-in Date:

        <input type="date" name="checkin" required>

        <br><br>

        Check-out Date:

        <input type="date" name="checkout" required>

        <br><br>

        Hotel:

        <select name="hotel" required>

            <option value="Riverside Hotel">
                Riverside Hotel
            </option>

            <option value="Lagoon View Hotel">
                Lagoon View Hotel
            </option>

            <option value="Nature Villa">
                Nature Villa
            </option>

            <option value="Beach Resort">
                Beach Resort
            </option>

        </select>

        <br><br>

        Room Type:

        <br>

        <input type="radio" name="room"
        value="Standard Double" required>

        Standard Double

        <br>

        <input type="radio" name="room"
        value="Deluxe Twin Room">

        Deluxe Twin Room

        <br>

        <input type="radio" name="room"
        value="Executive Suite">

        Executive Suite

        <br><br>

        <b>Activities</b>

        <br><br>

        <input type="checkbox"
        name="activities[]" value="Spa">

        Spa

        Hours:

        <input type="number"
        name="hours[Spa]" min="1">

        <br>

        <input type="checkbox"
        name="activities[]" value="Cycling">

        Cycling

        Hours:

        <input type="number"
        name="hours[Cycling]" min="1">

        <br>

        <input type="checkbox"
        name="activities[]" value="Swimming">

        Swimming

        Hours:

        <input type="number"
        name="hours[Swimming]" min="1">

        <br>

        <input type="checkbox"
        name="activities[]" value="Gym">

        Gym

        Hours:

        <input type="number"
        name="hours[Gym]" min="1">

        <br><br>

        Board Type:

        <br>

        <input type="radio" name="board"
        value="Half Board" required>

        Half Board

        <br>

        <input type="radio" name="board"
        value="Full Board">

        Full Board

        <br><br>

        <button type="submit" name="reserve">
            Reserve
        </button>

    </form>

    <?php

    if ($error != "") {

        echo "<p class='error'>$error</p>";

    }

    ?>

    <?php if ($result == true) { ?>

        <div class="receipt">

            <h2>Reservation Receipt</h2>

            <b>Customer Name:</b>
            <?php echo htmlspecialchars($customer); ?>

            <hr>

            Hotel:
            <?php echo htmlspecialchars($hotel); ?>

            <br><br>

            Room Type:
            <?php echo htmlspecialchars($room); ?>

            <br><br>

            Number of Days:
            <?php echo $days; ?>

            <br><br>

            Room Charges:
            Rs. <?php echo number_format($roomCharge, 2); ?>

            <br><br>

            Board Type:
            <?php echo htmlspecialchars($board); ?>

            <br><br>

            Board Charges:
            Rs. <?php echo number_format($boardCharge, 2); ?>

            <h3>Activities</h3>

            <?php

            foreach ($selectedActivities as $name => $details) {

                echo htmlspecialchars($name);

                echo " (" . $details['hours'] . "h) : ";

                echo "Rs. " . number_format($details['charge'], 2);

                echo "<br><br>";
            }

            ?>

            <hr>

            <h3>
                Total Charges:
                Rs. <?php echo number_format($total, 2); ?>
            </h3>

        </div>

    <?php } ?>

</div>

</body>
</html>