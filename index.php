<?php

include 'config.php';

$date = $_GET['date'] ?? date('Y-m-d');

// Get assignment members
$stmt = $conn->prepare("
    SELECT
        c.full_name,
        c.department,
        c.passing_year,
        am.cubicle_no,
        am.seat_no
    FROM assignment_members am
    JOIN assignments a ON a.id = am.assignment_id
    JOIN candidates c ON c.id = am.candidate_id
    WHERE a.assignment_date = ?
    ORDER BY am.cubicle_no, am.seat_no
");

$stmt->execute([$date]);
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Create six cubicles with four seats each
$groups = [];

for ($i = 1; $i <= 6; $i++) {
    $groups[$i] = [
        1 => null,
        2 => null,
        3 => null,
        4 => null
    ];
}

$standby = [];

// Arrange candidates according to their seat numbers
foreach ($members as $member) {

    if ($member['cubicle_no'] === null) {

        $standby[] = $member;

    } else {

        $cubicle = (int)$member['cubicle_no'];
        $seat = (int)$member['seat_no'];

        if (
            $cubicle >= 1 &&
            $cubicle <= 6 &&
            $seat >= 1 &&
            $seat <= 4
        ) {
            $groups[$cubicle][$seat] = $member;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travarsa | Smart Cubicle Assignment</title>

    <link rel="stylesheet" href="/travarsa_cubicle/assets/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        /* NAVBAR */

        .navbar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 40px;
            min-height: 110px;
            box-sizing: border-box;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .navbar .logo img {
            width: 170px;
            height: 100px;
            object-fit: contain;
        }

        .navbar-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }

        .navbar .admin-login {
            margin-left: auto;
        }


        /* Hero Section */

        .hero.hero-with-image {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            padding: 40px 0;
            min-height: 390px;
        }

        .hero-content {
            flex: 1;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .hero-image img {
            width: 100%;
            max-width: 520px;
            height: 340px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(38, 61, 80, 0.12);
        }


        /* Seating Arrangement */

        .seating-container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 15px;
        }

        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #263D50;
        }

        .cubicle-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .cubicle-card {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #DCE3E6;
            box-shadow: 0 8px 25px rgba(38, 61, 80, 0.08);
        }

        .cubicle-card h2 {
            text-align: center;
            color: #263D50;
            margin-bottom: 22px;
        }

        .screen {
            text-align: center;
            background: #DCECF5;
            color: #477F9D;
            padding: 9px;
            border-radius: 6px;
            margin: 0 auto 25px;
            max-width: 220px;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }


        /* Two by Two Seat Layout */

        .seat-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .movie-seat {
            min-height: 135px;
            background: #F5F3ED;
            border: 2px solid #DCE3E6;
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            box-sizing: border-box;
        }

        .movie-seat.occupied {
            background: #EAF3F8;
            border-color: #78AFCB;
        }

        .movie-seat.empty {
            background: #F5F3ED;
            border-style: dashed;
            color: #78838C;
        }

        .seat-number {
            font-size: 12px;
            color: #78838C;
            margin-bottom: 8px;
        }

        .candidate-name {
            font-size: 14px;
            font-weight: bold;
            color: #263D50;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .candidate-department {
            font-size: 12px;
            color: #78838C;
        }

        .passing-year {
            margin-top: 7px;
            background: #DCECF5;
            color: #477F9D;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }


        /* Standby */

        .standby {
            margin-top: 30px;
            padding: 20px;
            background: #FFFFFF;
            border-radius: 12px;
            text-align: center;
        }


        /* Responsive Design */

        @media (max-width: 768px) {

            .navbar {
                padding: 8px 15px;
                min-height: 90px;
            }

            .navbar .logo img {
                width: 110px;
                height: 75px;
            }

            .navbar-center h2 {
                font-size: 18px !important;
                letter-spacing: 2px !important;
            }

            .navbar-center p {
                font-size: 8px !important;
                letter-spacing: 3px !important;
            }

            .hero.hero-with-image {
                flex-direction: column;
                align-items: flex-start;
                gap: 25px;
            }

            .hero-image {
                width: 100%;
            }

            .hero-image img {
                max-width: 100%;
                height: 250px;
            }

        }

        @media (max-width: 750px) {

            .cubicle-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 400px) {

            .movie-seat {
                min-height: 115px;
                padding: 8px 5px;
            }

            .candidate-name {
                font-size: 12px;
            }

            .navbar .logo img {
                width: 85px;
                height: 65px;
            }

            .navbar-center {
                left: 48%;
            }

            .navbar-center h2 {
                font-size: 15px !important;
            }

            .navbar-center p {
                font-size: 7px !important;
                letter-spacing: 2px !important;
            }

            .navbar .admin-login {
                font-size: 11px;
            }

        }


        /* Print Design */

        @media print {

            .navbar,
            .hero,
            .date-form,
            .print-button {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .seating-container {
                max-width: 100%;
                margin: 0;
                padding: 10px;
            }

            .cubicle-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .cubicle-card {
                box-shadow: none;
                break-inside: avoid;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <a href="index.php" class="logo">
        <img src="assets/images/logo.jpeg" alt="Travarsa Technology">
    </a>

    <!-- Company Heading -->

    <div class="navbar-center">

        <h2 style="
            font-family: 'Cinzel', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 4px;
            color: #263D50;
            margin: 0;
            text-align: center;
        ">
            TRAVARSA
        </h2>

        <p style="
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 7px;
            color: #78AFCB;
            margin: 4px 0 0 0;
            text-align: center;
        ">
            TECHNOLOGY
        </p>

    </div>

    <a href="login.php" class="admin-login">
        Admin Login <span>→</span>
    </a>

</header>


<main class="dashboard">

    <!-- HERO SECTION WITH RIGHT SIDE IMAGE -->

    <section class="hero hero-with-image">

        <div class="hero-content">

            <p>INTERNAL WORKSPACE</p>

            <h1>Smart Cubicle<br>Assignment</h1>

            <p>Daily team seating arrangement.</p>

        </div>

        <div class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85"
                alt="Modern professional office workspace"
            >

        </div>

    </section>


    <!-- DATE SELECTION -->

    <form method="GET" class="date-form">

        <input
            type="date"
            name="date"
            value="<?= htmlspecialchars($date) ?>"
            required
        >

        <button type="submit">
            View Assignment
        </button>

    </form>


    <?php if (empty($members)): ?>

        <div class="no-assignment">

            <h2>No assignment available for this date.</h2>

            <p>Please check another date or contact the administrator.</p>

        </div>

    <?php else: ?>


        <!-- SEATING PLAN -->

        <div class="seating-container">

            <h2 class="page-title">

                Seating Plan:
                <?= htmlspecialchars(date('d M Y', strtotime($date))) ?>

            </h2>


            <div class="cubicle-grid">

                <?php foreach ($groups as $number => $seats): ?>

                    <div class="cubicle-card">

                        <h2>
                            Cubicle <?= sprintf('%02d', $number) ?>
                        </h2>

                        <div class="screen">
                            FRONT
                        </div>


                        <div class="seat-layout">

                            <?php foreach ($seats as $seatNumber => $person): ?>

                                <?php if ($person): ?>

                                    <div class="movie-seat occupied">

                                        <div class="seat-number">
                                            Seat <?= $seatNumber ?>
                                        </div>

                                        <div class="candidate-name">
                                            <?= htmlspecialchars($person['full_name']) ?>
                                        </div>

                                        <div class="candidate-department">
                                            <?= htmlspecialchars($person['department']) ?>
                                        </div>

                                        <div class="passing-year">
                                            Batch <?= htmlspecialchars($person['passing_year']) ?>
                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div class="movie-seat empty">

                                        <div class="seat-number">
                                            Seat <?= $seatNumber ?>
                                        </div>

                                        <strong>EMPTY</strong>

                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- STANDBY CANDIDATES -->

            <?php if (!empty($standby)): ?>

                <div class="standby">

                    <h2>Standby Candidates</h2>

                    <?php foreach ($standby as $person): ?>

                        <h3>
                            <?= htmlspecialchars($person['full_name']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($person['department']) ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <br>

            <div style="text-align:center;">

                <button
                    type="button"
                    class="print-button"
                    onclick="window.print()"
                >
                    Print Assignment
                </button>

            </div>

        </div>


    <?php endif; ?>


</main>

</body>
</html>