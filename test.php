<?php
    // DOMESTIC
    $tz = new DateTimeZone('Asia/Manila');
    $MNL = new DateTime('now', $tz); 

    // INTERNATIONAL
    $jptz = new DateTimeZone('Asia/Tokyo');
    $JP = new DateTime('now', $jptz);

    $taitz = new DateTimeZone('Asia/Taipei');
    $TAI = new DateTime('now', $taitz);

    $meltz = new DateTimeZone('Australia/Melbourne');
    $MEL = new DateTime('now', $meltz);

    $dutz = new DateTimeZone('Asia/Dubai');
    $DUB = new DateTime('now', $dutz);

    $stutz = new DateTimeZone('Europe/Berlin');
    $STU = new DateTime('now', $stutz);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP FLIGHT schedule</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color:rgb(224, 224, 224);
        padding: 20px;
    }
    h2{
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 15px;
        table-layout: fixed;
    }

    td {
        vertical-align: top;
        padding: 0;
    }

    .card {
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        transition: 0.3s;
        width: 100%;
        background-color: white;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card:hover {
        box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        color: white;
        background-color: #FF9900;
    }

    .container {
        padding: 15px;
        flex-grow: 1;
    }

    h4 {
        margin: 0 0 10px 0;
        font-size: 1.1em;
    }

    p {
        margin: 0;
        color: #555;
    }
</style>
</head>
<body>
    <h1>FLIGHT SCHEDULES</h1>
    <!-- =================================================DOMESTIC================================================= -->
    <h2>DOMESTIC FLIGHTS</h2>
    <table> 
        <thead>
            <tr>
                <th>ORIGIN </th>
                <th>DEPARTURE TO</th>
                <th>TIME</th> 
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    <div class="card">
                        <img src="clark.jpg" alt="Clark">
                        <div class="container">
                            <h4><b>MANILA &#8594; CLARK</b></h4>
                            <p><b>Clark International Airport</b></p>
                            <p><b>ETA to CRK: <?= $MNL->format('g:i a') ?></b></p>
                        </div>
                    </div> 
                </td>

                <td>
                    <div class="card">
                        <img src="baguio.jpg" alt="Baguio">
                        <div class="container">
                            <h4><b>CLARK &#8594; BAGUIO</b></h4>
                            <p><b>Loakan Airport</b></p>
                            <p><b>ETA to BAG: <?= $MNL->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="card">
                        <img src="gensan.jpg" alt="Gen">
                        <div class="container">
                            <h4><b>CEBU &#8594; GENSAN</b></h4>
                            <p><b>General Santos International Airport</b></p>
                            <p><b>ETA to GEN: <?= $MNL->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="card">
                        <img src="bacolod.jpg" alt="Bacolod">
                        <div class="container">
                            <h4><b>CLARK &#8594; BACOLOD</b></h4>
                            <p><b>Bacolod-Silay International Airport</b></p>
                            <p><b>ETA to BSIA: <?= $MNL->format('g:i a') ?></b></p>
                        </div>
                    </div> 
                </td>

                <td>
                    <div class="card">
                        <img src="cebu.jpg" alt="Cebu">
                        <div class="container">
                            <h4><b>CLARK &#8594; CEBU</b></h4>
                            <p><b>Mactan-Cebu International Airport</b></p>
                            <p><b>ETA to CEB: <?= $MNL->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <!-- =================================================INTERNATIONAL================================================= -->
    <h2>INTERNATIONAL FLIGHTS</h2>
    <table> 
        <thead>
            <tr>
                <th>ORIGIN </th>
                <th>DEPARTURE TO</th>
                <th>TIME</th> 
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    <div class="card">
                        <img src="narita.jpg" alt="narita">
                        <div class="container">
                            <h4><b>MANILA &#8594; NARITA</b></h4>
                            <p><b>Narita International Airport</b></p>
                            <p><b>ETA to NRT Time: <?= $JP->format('g:i a') ?></b></p>
                        </div>
                    </div> 
                </td>

                <td>
                    <div class="card">
                        <img src="taipei.jpg" alt="Taipei">
                        <div class="container">
                            <h4><b>NARITA &#8594; TAIPEI</b></h4>
                            <p><b>Taipei Taoyuan International Airport</b></p>
                            <p><b>ETA to TPE Time: <?= $TAI->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="card">
                        <img src="melbourne.jpg" alt="mel">
                        <div class="container">
                            <h4><b>TAIPEI &#8594; MELBOURNE</b></h4>
                            <p><b>Tullamarine Airport</b></p>
                            <p><b>ETA to MEL Time: <?= $MEL->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="card">
                        <img src="dubai.jpeg" alt="dubai">
                        <div class="container">
                            <h4><b>MELBOURNE &#8594; DUBAI</b></h4>
                            <p><b>Dubai International Airport</b></p>
                            <p><b>ETA to DXB Time: <?= $DUB->format('g:i a') ?></b></p>
                        </div>
                    </div> 
                </td>

                <td>
                    <div class="card">
                        <img src="stut.jpg" alt="Stuttgart">
                        <div class="container">
                            <h4><b>DUBAI &#8594; STUTTGART</b></h4>
                            <p><b>Stuttgart International Airport</b></p>
                            <p><b>ETA to STR: <?= $STU->format('g:i a') ?></b></p>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>