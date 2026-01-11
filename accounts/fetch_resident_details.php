<?php
include '../database/db.php';

$query = $_GET['query'] ?? '';

// SQL query to search for resident details by first or last name
$sql = "SELECT 
            r.resident_id,
            CONCAT(r.last_name, ', ', r.first_name, ' ', IFNULL(CONCAT(SUBSTRING(r.middle_name, 1, 1), '.'), ''), ' ', IFNULL('', '')) AS fullName,
            r.first_name,
            r.last_name,
            g.gender_Name AS sex,
            g.gender_ID AS gender_ID,
            r.birthdate AS birthdate,
            r.phone,
            r.marital_id,
            CONCAT(
                COALESCE(CONCAT(p.purok_Name, ', '), ''),
                COALESCE(CONCAT('unit#', ' ', a.address_Unit_Room_Floor_num, ', '), ''),
                COALESCE(CONCAT(a.address_BuildingName, ', '), ''),
                COALESCE(CONCAT('Lot ', a.address_Lot_No, ', '), ''),
                COALESCE(CONCAT('Block ', a.address_Block_No, ', '), ''),
                COALESCE(CONCAT('Phase ', a.address_Phase_No, ', '), ''),
                COALESCE(CONCAT('House# ', a.address_House_No, ', '), ''),
                COALESCE(CONCAT(a.address_Street_Name, ' Street, '), ''),
                COALESCE(CONCAT(a.address_Subdivision, ' Subdivision, '), ''),
                'Lanao'
            ) AS address
        FROM resident r
        LEFT JOIN ref_gender g ON r.gender_id = g.gender_ID
        LEFT JOIN resident_address a ON r.address_id = a.address_ID
        LEFT JOIN ref_purok p ON a.purok_id = p.purok_ID
        WHERE (r.first_name LIKE ? OR r.last_name LIKE ?) 
        AND r.status = 'active'
        LIMIT 20";

$stmt = $conn->prepare($sql);
$searchTerm = "%$query%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Create an array to store the resident details
$residents = [];
while ($row = $result->fetch_assoc()) {
    $residents[] = [
        'resident_id' => $row['resident_id'],
        'fullName' => $row['fullName'],
        'last_name' => $row['last_name'],
        'first_name' => $row['first_name'],
        'sex' => $row['sex'],
        'birthdate' => $row['birthdate'],
        'phone' => $row['phone'],
        'address' => $row['address'],
        'gender_ID' => $row['gender_ID'],
        'marital_id' => $row['marital_id']
        
        
    ];
}
// Return the data as JSON
header('Content-Type: application/json');
echo json_encode($residents);

?>

