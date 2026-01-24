<?php
$domesticFlights = [
    [
        "flightNo" => "PAL6782",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "CRK",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "departure" => "2026-01-26 08:00",
        "duration" => 60,
        "image" => "clark.jpg"
    ],
    [
        "flightNo" => "CEB1012",
        "airline" => "Cebu Pacific",
        "from" => "CRK",
        "to" => "BAG",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "departure" => "2026-01-26 09:30",
        "duration" => 50,
        "image" => "baguio.jpg"
    ],
    [
        "flightNo" => "GAP2357",
        "airline" => "PAL Express",
        "from" => "CEB",
        "to" => "GEN",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "departure" => "2026-01-26 11:00",
        "duration" => 80,
        "image" => "gensan.jpg"
    ],
    [
        "flightNo" => "CEB124",
        "airline" => "Cebu Pacific",
        "from" => "CRK",
        "to" => "BCD",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "departure" => "2026-01-26 13:00",
        "duration" => 70,
        "image" => "bacolod.jpg"
    ],
    [
        "flightNo" => "CEB4310",
        "airline" => "Cebu Pacific",
        "from" => "CRK",
        "to" => "CEB",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "departure" => "2026-01-26 15:00",
        "duration" => 75,
        "image" => "cebu.jpg"
    ]
];

$internationalFlights = [
    [
        "flightNo" => "JAL746",
        "airline" => "Japan Airlines",
        "from" => "MNL",
        "to" => "NRT",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "departure" => "2026-01-26 07:00",
        "duration" => 260,
        "image" => "narita.jpg"
    ],
    [
        "flightNo" => "EVA195",
        "airline" => "EVA Air",
        "from" => "NRT",
        "to" => "TPE",
        "originTZ" => "Asia/Tokyo",
        "destTZ" => "Asia/Taipei",
        "departure" => "2026-01-26 13:00",
        "duration" => 210,
        "image" => "taipei.jpg"
    ],
    [
        "flightNo" => "TTW203",
        "airline" => "Tiger Air",
        "from" => "TPE",
        "to" => "MEL",
        "originTZ" => "Asia/Taipei",
        "destTZ" => "Australia/Melbourne",
        "departure" => "2026-01-26 18:00",
        "duration" => 480,
        "image" => "melbourne.jpg"
    ],
    [
        "flightNo" => "UAE409",
        "airline" => "Emirates",
        "from" => "MEL",
        "to" => "DXB",
        "originTZ" => "Australia/Melbourne",
        "destTZ" => "Asia/Dubai",
        "departure" => "2026-01-27 01:00",
        "duration" => 840,
        "image" => "dubai.jpeg"
    ],
    [
        "flightNo" => "DLH128",
        "airline" => "Lufthansa",
        "from" => "DXB",
        "to" => "STR",
        "originTZ" => "Asia/Dubai",
        "destTZ" => "Europe/Berlin",
        "departure" => "2026-01-27 12:00",
        "duration" => 390,
        "image" => "stuttgart.jpg"
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flight Schedules</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header class="page-header">
    <h1>Flight Schedules</h1>
</header>

<main>

<!-- =============================================DOMESTIC============================================= -->
 
<h2>DOMESTIC FLIGHTS</h2>
<div class="flights-container">
<?php foreach ($domesticFlights as $flight): ?>

<?php
$dep = new DateTime($flight["departure"], new DateTimeZone($flight["originTZ"]));
$arr = clone $dep;
$arr->add(new DateInterval("PT{$flight['duration']}M"));
$arr->setTimezone(new DateTimeZone($flight["destTZ"]));
$duration = $dep->diff($arr);
?>

<div class="card">
    <img src="images/<?= $flight['image'] ?>">
    <div class="card-content">
        <p><b><?= $flight['flightNo'] ?> – <?= $flight['airline'] ?></b></p>
        <p><?= $flight['from'] ?> → <?= $flight['to'] ?></p>
        <p><strong>Departure</strong>: <?= $dep->format("M d, Y g:i a") ?></p>
        <p><strong>Arrival</strong>: <?= $arr->format("M d, Y g:i a") ?></p>
        <p><strong>Duration</strong>: <?= $duration->h ?>h <?= $duration->i ?>m</p>
        <p><strong>Timezone</strong>: <?= $flight['originTZ'] ?></p>
    </div>
</div>

<?php endforeach; ?>
</div>
<!-- =============================================INTERNATIONAL============================================= -->
<h2>INTERNATIONAL FLIGHTS</h2>
<div class="flights-container">
<?php foreach ($internationalFlights as $flight): ?>

<?php
$dep = new DateTime($flight["departure"], new DateTimeZone($flight["originTZ"]));
$arr = clone $dep;
$arr->add(new DateInterval("PT{$flight['duration']}M"));
$arr->setTimezone(new DateTimeZone($flight["destTZ"]));
$duration = $dep->diff($arr);
?>

<div class="card">
    <img src="images/<?= $flight['image'] ?>">
    <div class="card-content">
        <p><b><?= $flight['flightNo'] ?> – <?= $flight['airline'] ?></b></p>
        <p><?= $flight['from'] ?> → <?= $flight['to'] ?></p>
        <p><strong>Departure</strong>: <?= $dep->format("M d, Y g:i a") ?></p>
        <p><strong>Arrival</strong>: <?= $arr->format("M d, Y g:i a") ?></p>
        <p><strong>Duration</strong>: <?= $duration->h ?>h <?= $duration->i ?>m</p>
        <p><strong>Timezone</strong>: <?= $flight['destTZ'] ?></p>
    </div>
</div>

<?php endforeach; ?>

</div>

</main>

<footer class="page-footer">
    <p>WD-201 - Santos Jeorge Andrei Benedict M.</p>
</footer>

</body>
</html>
