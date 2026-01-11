<?php
ob_start();
    session_start();

    $role = $_SESSION['role'];
    $lname = $_SESSION['last_name'];
    $fname = $_SESSION['first_name'];
    $middle_name = $_SESSION['middle_name'];

    // Define permissions for each role
    $permissions = [
        'Barangay Secretary' => ['dashboard', 'account', 'clearance', 'peace', 'resident', 'announcements', 'financial'],
        'Barangay Captain' => ['dashboard', 'clearance', 'peace', 'resident', 'announcements'],
        'Barangay Treasurer' => ['dashboard', 'clearance', 'resident', 'announcements', 'financial'],
    ];

    // Get the user's allowed links based on their role
    $allowed_links = $permissions[$role] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanao BMS</title>
    <link rel="stylesheet" href="nger.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div id="nav">
        <img src="../assets/Lanao.png" width="60px" alt="" id="logo">
        <div id="container">
            <?php if (in_array('dashboard', $allowed_links)): ?>
                <a href="dashboard.php?id=dashboard"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg>  Dashboard</a>
            <?php endif; ?>
            <?php if (in_array('account', $allowed_links)): ?>
                <a href="dashboard.php?id=account"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/></svg> Account</a>
            <?php endif; ?>
            <?php if (in_array('clearance', $allowed_links)): ?>
                <a href="dashboard.php?id=clearance"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M128 0C92.7 0 64 28.7 64 64l0 96 64 0 0-96 226.7 0L384 93.3l0 66.7 64 0 0-66.7c0-17-6.7-33.3-18.7-45.3L400 18.7C388 6.7 371.7 0 354.7 0L128 0zM384 352l0 32 0 64-256 0 0-64 0-16 0-16 256 0zm64 32l32 0c17.7 0 32-14.3 32-32l0-96c0-35.3-28.7-64-64-64L64 192c-35.3 0-64 28.7-64 64l0 96c0 17.7 14.3 32 32 32l32 0 0 64c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-64zM432 248a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"/></svg> Clearance and Form</a>
            <?php endif; ?>
            <?php if (in_array('peace', $allowed_links)): ?>
                <a href="dashboard.php?id=peace"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M0 80l0 48c0 17.7 14.3 32 32 32l16 0 48 0 0-80c0-26.5-21.5-48-48-48S0 53.5 0 80zM112 32c10 13.4 16 30 16 48l0 304c0 35.3 28.7 64 64 64s64-28.7 64-64l0-5.3c0-32.4 26.3-58.7 58.7-58.7L480 320l0-192c0-53-43-96-96-96L112 32zM464 480c61.9 0 112-50.1 112-112c0-8.8-7.2-16-16-16l-245.3 0c-14.7 0-26.7 11.9-26.7 26.7l0 5.3c0 53-43 96-96 96l176 0 96 0z"/></svg> Peace and Order</a>
            <?php endif; ?>
            <?php if (in_array('resident', $allowed_links)): ?>
                <a href="dashboard.php?id=resident"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M112 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm40 304l0 128c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-223.1L59.4 304.5c-9.1 15.1-28.8 20-43.9 10.9s-20-28.8-10.9-43.9l58.3-97c17.4-28.9 48.6-46.6 82.3-46.6l29.7 0c33.7 0 64.9 17.7 82.3 46.6l58.3 97c9.1 15.1 4.2 34.8-10.9 43.9s-34.8 4.2-43.9-10.9L232 256.9 232 480c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-128-16 0z"/></svg> Resident Profiling</a>
            <?php endif; ?>
            <?php if (in_array('announcements', $allowed_links)): ?>
                <a href="dashboard.php?id=announcements"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M224 0c-17.7 0-32 14.3-32 32l0 19.2C119 66 64 130.6 64 208l0 18.8c0 47-17.3 92.4-48.5 127.6l-7.4 8.3c-8.4 9.4-10.4 22.9-5.3 34.4S19.4 416 32 416l384 0c12.6 0 24-7.4 29.2-18.9s3.1-25-5.3-34.4l-7.4-8.3C401.3 319.2 384 273.9 384 226.8l0-18.8c0-77.4-55-142-128-156.8L256 32c0-17.7-14.3-32-32-32zm45.3 493.3c12-12 18.7-28.3 18.7-45.3l-64 0-64 0c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7z"/></svg> Announcements</a>
            <?php endif; ?>
        </div>
    </div>

    <div id="charts">
        <?php
        include "menu.php";

        if(isset($_GET["id"])){
            
            if($_GET["id"] == "dashboard") {
                include "charts.php";
            } elseif($_GET["id"] == "peace"){
                include "../PeaceAndOrder/incident_list.php";
            } elseif($_GET["id"] == "newIncident"){
                include "../PeaceAndOrder/newIncident.php";
            } elseif($_GET["id"] == "resident"){
                include "../Resident_Profiling/resident_profiling.php";
            } elseif($_GET["id"] == "account"){
                include "../accounts/accounts.php";
            } elseif($_GET["id"] == "newPerson"){
                include "../PeaceAndOrder/new_person.php";
            } elseif($_GET["id"] == "viewPerson"){
                include "../PeaceAndOrder/view_person_involve.php";
            } elseif($_GET["id"] == "edit_person"){
                include "../PeaceAndOrder/edit_person.php";
            }
            elseif($_GET["id"] == "editIncident"){
                include "../PeaceAndOrder/edit_incident.php";
            } elseif($_GET["id"] == "announcements"){
                include "../announcements/announcements.php";
            } elseif($_GET["id"] == "sms"){
                include "../announcements/sms_logs.php";
            } elseif($_GET["id"] == "clearance"){
                include "../ClearanceAndForm/clearance_and_form.php";
            } elseif($_GET["id"] == "profile"){
                include "../accounts/profile.php";
            }elseif($_GET["id"] == "cl_reports"){
                include "../ClearanceAndForm/clearanceReport.php";
            } elseif($_GET["id"] == "user_profile"){
                include "../accounts/user-profile.php";
            } elseif($_GET["id"] == "inactive"){
                include "../Resident_Profiling/inactives.php";
            } elseif($_GET["id"] == "resident_report"){
                include "../Resident_Profiling/residentReport.php";
            } elseif($_GET["id"] == "document_status"){
                include "../ClearanceAndForm/documents.php";
            } elseif($_GET["id"] == "released"){
                include "../ClearanceAndForm/released_doc.php";
            }else {
                include "charts.php";
            }
            
        } else {
            include "charts.php";
        }
        ?>
    </div>

    <script src="https://kit.fontawesome.com/b2c9f4dee0.js" crossorigin="anonymous"></script>
</body>
</html>
