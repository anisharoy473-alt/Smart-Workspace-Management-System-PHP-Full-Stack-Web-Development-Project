<?php

include 'config.php';
checkAdmin();


// GET TOTAL CANDIDATES

$stmt = $conn->query("
    SELECT COUNT(*) 
    FROM candidates
    WHERE status = 1
");

$totalCandidates = $stmt->fetchColumn();


// GET TOTAL ASSIGNMENTS

$stmt = $conn->query("
    SELECT COUNT(*)
    FROM assignments
");

$totalAssignments = $stmt->fetchColumn();


// ADMIN NAME

$adminName = $_SESSION['admin_name'] ?? 'Admin';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Travarsa Technology</title>

    <link rel="stylesheet" href="/travarsa_cubicle/assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F4F3EC;
            font-family: 'DM Sans', sans-serif;
            color: #263D50;
        }


        /* NAVBAR */

        .navbar {
            height: 105px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 6%;
            border-bottom: 1px solid #E1E5E7;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .logo img {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .navbar-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }

        .navbar-center h2 {
            font-family: 'Cinzel', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 4px;
            color: #263D50;
            margin: 0;
        }

        .navbar-center p {
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 7px;
            color: #78AFCB;
            margin: 4px 0 0;
        }

        .admin-login {
            text-decoration: none;
            color: #477F9D;
            border: 1px solid #78AFCB;
            padding: 13px 23px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .admin-login:hover {
            background: #477F9D;
            color: white;
        }


        /* MAIN LAYOUT */

        .dashboard-layout {
            display: flex;
            min-height: calc(100vh - 105px);
        }


        /* SIDEBAR */

        .sidebar {
            width: 255px;
            min-width: 255px;
            background: #FFFFFF;
            border-right: 1px solid #E1E5E7;
            padding: 30px 18px;
        }

        .sidebar-heading {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #91A0AA;
            padding: 0 14px;
            margin-bottom: 22px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            border-radius: 9px;
            text-decoration: none;
            color: #526573;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .sidebar-menu a:hover {
            background: #EDF5F8;
            color: #263D50;
        }

        .sidebar-menu a.active {
            background: #DCECF5;
            color: #263D50;
            border-left: 4px solid #477F9D;
        }

        .menu-icon {
            width: 23px;
            font-size: 18px;
            text-align: center;
        }


        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            padding: 45px 40px;
            min-width: 0;
        }

        .welcome-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        .welcome-section h1 {
            font-size: 31px;
            color: #263D50;
            margin: 0 0 8px;
        }

        .welcome-section p {
            font-size: 14px;
            color: #78838C;
            margin: 0;
        }

        .welcome-date {
            background: #FFFFFF;
            padding: 15px 22px;
            border-radius: 10px;
            border: 1px solid #E1E5E7;
            text-align: right;
        }

        .welcome-date span {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #78AFCB;
            margin-bottom: 6px;
        }

        .welcome-date h3 {
            margin: 0;
            color: #263D50;
            font-size: 16px;
        }


        /* STATISTICS CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #FFFFFF;
            padding: 28px;
            border-radius: 13px;
            border: 1px solid #E1E5E7;
            box-shadow: 0 5px 18px rgba(38, 61, 80, 0.04);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(38, 61, 80, 0.08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .stat-card p {
            font-size: 13px;
            font-weight: 600;
            color: #78838C;
            margin: 0;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #EAF3F7;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-card h2 {
            font-size: 35px;
            margin: 0;
            color: #263D50;
        }

        .stat-card small {
            display: block;
            margin-top: 7px;
            font-size: 12px;
            color: #91A0AA;
        }


        /* QUICK ACCESS */

        .quick-section {
            margin-top: 38px;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading span {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #78AFCB;
        }

        .section-heading h2 {
            margin: 7px 0 0;
            font-size: 23px;
            color: #263D50;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .quick-card {
            background: #FFFFFF;
            border: 1px solid #E1E5E7;
            border-radius: 11px;
            padding: 21px;
            text-decoration: none;
            color: #263D50;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .quick-card:hover {
            background: #EAF3F7;
            transform: translateY(-3px);
            border-color: #B7D5E4;
        }

        .quick-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 10px;
            background: #DCECF5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .quick-card h3 {
            font-size: 14px;
            margin: 0 0 5px;
        }

        .quick-card p {
            font-size: 11px;
            color: #87939B;
            margin: 0;
        }

        .quick-arrow {
            margin-left: auto;
            color: #78AFCB;
            font-size: 20px;
        }


        /* FOOTER */

        .dashboard-footer {
            margin-top: 45px;
            padding: 20px 0;
            border-top: 1px solid #E1E5E7;
            color: #91A0AA;
            font-size: 12px;
            text-align: center;
        }


        /* RESPONSIVE DESIGN */

        @media(max-width: 900px) {

            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .main-content {
                padding: 35px 25px;
            }

        }


        @media(max-width: 650px) {

            .navbar {
                height: 85px;
                padding: 8px 15px;
            }

            .navbar .logo img {
                width: 60px;
                height: 60px;
            }

            .navbar-center h2 {
                font-size: 17px;
                letter-spacing: 2px;
            }

            .navbar-center p {
                font-size: 8px;
                letter-spacing: 4px;
            }

            .admin-login {
                padding: 9px 12px;
                font-size: 11px;
            }

            .dashboard-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
                padding: 15px;
                border-right: none;
                border-bottom: 1px solid #E1E5E7;
            }

            .sidebar-heading {
                margin-bottom: 12px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 7px;
            }

            .sidebar-menu a {
                padding: 11px 9px;
                font-size: 11px;
                gap: 7px;
            }

            .menu-icon {
                font-size: 15px;
            }

            .main-content {
                padding: 28px 17px;
            }

            .welcome-section h1 {
                font-size: 25px;
            }

            .welcome-date {
                text-align: left;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

        }


        @media(min-width: 651px) and (max-width: 950px) {

            .quick-grid {
                grid-template-columns: 1fr;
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


    <!-- COMPANY HEADING -->

    <div class="navbar-center">

        <h2>
            TRAVARSA
        </h2>

        <p>
            TECHNOLOGY
        </p>

    </div>


    <a href="logout.php" class="admin-login">
        Logout <span>→</span>
    </a>

</header>



<!-- DASHBOARD LAYOUT -->

<div class="dashboard-layout">


    <!-- SIDEBAR -->

    <aside class="sidebar">

        <p class="sidebar-heading">
            MAIN MENU
        </p>


        <nav class="sidebar-menu">


            <a href="admin.php" class="active">

                <span class="menu-icon">⌂</span>

                Admin Dashboard

            </a>


            <a href="admin/candidates.php">

                <span class="menu-icon">♙</span>

                Manage Candidates

            </a>


            <a href="admin/generate.php">

                <span class="menu-icon">✚</span>

                Generate Assignment

            </a>


            <a href="admin/history.php">

                <span class="menu-icon">◷</span>

                Assignment History

            </a>


            <a href="admin/fairness_tracker.php">

                <span class="menu-icon">⚖</span>

                Fairness Tracker

            </a>


            <a href="admin/analytics.php">

                <span class="menu-icon">▥</span>

                Analytics Dashboard

            </a>


            <a href="admin/leave_management.php">

                <span class="menu-icon">▣</span>

                Leave Management

            </a>


            <a href="admin/substitute_management.php">

                <span class="menu-icon">⇄</span>

                Substitute Management

            </a>


        </nav>

    </aside>



    <!-- MAIN CONTENT -->

    <main class="main-content">


        <!-- WELCOME SECTION -->

        <section class="welcome-section">

            <div>

                <h1>
                    Admin Dashboard
                </h1>

                <p>
                    Welcome back, <?= htmlspecialchars($adminName) ?>.
                    Manage your workspace from one place.
                </p>

            </div>


            <div class="welcome-date">

                <span>ADMIN DASHBOARD</span>

                <h3>
                    <?= date('d F Y') ?>
                </h3>

            </div>

        </section>



        <!-- STATISTICS -->

        <section class="stats-grid">


            <div class="stat-card">

                <div class="stat-top">

                    <p>Total Candidates</p>

                    <div class="stat-icon">
                        ♙
                    </div>

                </div>

                <h2>
                    <?= $totalCandidates ?>
                </h2>

                <small>
                    Currently active candidates
                </small>

            </div>



            <div class="stat-card">

                <div class="stat-top">

                    <p>Total Assignments</p>

                    <div class="stat-icon">
                        ▦
                    </div>

                </div>

                <h2>
                    <?= $totalAssignments ?>
                </h2>

                <small>
                    Total generated assignments
                </small>

            </div>


        </section>



        <!-- QUICK ACCESS -->

        <section class="quick-section">


            <div class="section-heading">

                <span>WORKSPACE MANAGEMENT</span>

                <h2>Quick Access</h2>

            </div>



            <div class="quick-grid">


                <a href="admin/candidates.php" class="quick-card">

                    <div class="quick-icon">
                        ♙
                    </div>

                    <div>

                        <h3>Manage Candidates</h3>

                        <p>Add, edit and view candidates</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/generate.php" class="quick-card">

                    <div class="quick-icon">
                        ✚
                    </div>

                    <div>

                        <h3>Generate Assignment</h3>

                        <p>Create a new seating arrangement</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/history.php" class="quick-card">

                    <div class="quick-icon">
                        ◷
                    </div>

                    <div>

                        <h3>Assignment History</h3>

                        <p>View previous assignments</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/fairness_tracker.php" class="quick-card">

                    <div class="quick-icon">
                        ⚖
                    </div>

                    <div>

                        <h3>Fairness Tracker</h3>

                        <p>Review candidate allocation patterns</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/analytics.php" class="quick-card">

                    <div class="quick-icon">
                        ▥
                    </div>

                    <div>

                        <h3>Analytics Dashboard</h3>

                        <p>View workspace statistics and reports</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/leave_management.php" class="quick-card">

                    <div class="quick-icon">
                        ▣
                    </div>

                    <div>

                        <h3>Leave Management</h3>

                        <p>Manage candidate availability</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>



                <a href="admin/substitute_management.php" class="quick-card">

                    <div class="quick-icon">
                        ⇄
                    </div>

                    <div>

                        <h3>Substitute Management</h3>

                        <p>Manage substitute assignments</p>

                    </div>

                    <span class="quick-arrow">→</span>

                </a>


            </div>

        </section>



        <!-- FOOTER -->

        <footer class="dashboard-footer">

            © <?= date('Y') ?> Travarsa Technology.
            Smart Workspace Management System.

        </footer>


    </main>


</div>


</body>
</html>