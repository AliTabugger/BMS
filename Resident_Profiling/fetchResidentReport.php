<?php
require '../database/db.php'; // Include the database connection

$type = $_GET['type']; // The report type selected from the dropdown

$response = [];

// Helper function to calculate age
function calculateAge($birthdate) {
    $dob = new DateTime($birthdate);
    $now = new DateTime();
    return $now->diff($dob)->y;
}

switch ($type) {
    case 'resident_demographics':
        // Resident Demographics Report
        $query = "SELECT 
                    COUNT(*) AS total_residents,
                    SUM(CASE WHEN gender_id = 1 THEN 1 ELSE 0 END) AS male_count,
                    SUM(CASE WHEN gender_id = 2 THEN 1 ELSE 0 END) AS female_count,
                    (SELECT COUNT(*) FROM resident WHERE marital_id = 1) AS single_count,
                    (SELECT COUNT(*) FROM resident WHERE marital_id = 2) AS married_count,
                    (SELECT COUNT(*) FROM resident WHERE marital_id = 3) AS widowed_count,
                    (SELECT COUNT(*) FROM resident WHERE marital_id = 4) AS separated_count,
                    (SELECT COUNT(*) FROM resident WHERE marital_id = 5) AS other_marital_status,
                    (SELECT COUNT(*) FROM resident WHERE religion_id = 1) AS catholic_count,
                    (SELECT COUNT(*) FROM resident WHERE religion_id = 2) AS muslim_count,
                    (SELECT COUNT(*) FROM resident WHERE religion_id = 3) AS christian_count
                  FROM resident";
        $result = $conn->query($query);
        $response['headers'] = ['Total Residents', 'Male', 'Female', 'Single', 'Married', 'Widowed', 'Separated', 'Others', 'Catholic', 'Muslim', 'Christian'];
        $response['rows'] = $result->fetch_all(MYSQLI_NUM);
        break;

    case 'age_group_distribution':
        // Age Group Distribution Report
        $query = "SELECT 
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 0 AND 17 THEN 1 ELSE 0 END) AS minors,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 18 AND 30 THEN 1 ELSE 0 END) AS youth,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 31 AND 60 THEN 1 ELSE 0 END) AS adults,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) >= 61 THEN 1 ELSE 0 END) AS seniors
                  FROM resident";
        $result = $conn->query($query);
        $response['headers'] = ['Minors (0-17)', 'Youth (18-30)', 'Adults (31-60)', 'Seniors (61+)'];
        $response['rows'] = $result->fetch_all(MYSQLI_NUM);
        break;

    case 'residents_by_purok':
        // Residents by Purok Report
        $query = "SELECT 
                    ra.purok_ID,
                    CONCAT(r.first_name, ' ', r.last_name) AS full_name,
                    ra.address_Street_Name,
                    ra.address_House_No,
                    r.phone
                  FROM resident r
                  INNER JOIN resident_address ra ON r.address_id = ra.address_ID
                  ORDER BY ra.purok_ID";
        $result = $conn->query($query);
        $response['headers'] = ['Purok', 'Full Name', 'Street Name', 'House No', 'Phone'];
        $response['rows'] = $result->fetch_all(MYSQLI_NUM);
        break;

    case 'residents_by_barangay':
        // Residents by Barangay Report
        $query = "SELECT 
                    ra.brgy_ID,
                    CONCAT(r.first_name, ' ', r.last_name) AS full_name,
                    ra.address_Street_Name,
                    ra.address_House_No,
                    r.phone
                  FROM resident r
                  INNER JOIN resident_address ra ON r.address_id = ra.address_ID
                  ORDER BY ra.brgy_ID";
        $result = $conn->query($query);
        $response['headers'] = ['Barangay', 'Full Name', 'Street Name', 'House No', 'Phone'];
        $response['rows'] = $result->fetch_all(MYSQLI_NUM);
        break;

    default:
        $response['headers'] = [];
        $response['rows'] = [];
        break;
}

// Output the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
