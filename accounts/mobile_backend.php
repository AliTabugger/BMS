<?php
header("Access-Control-Allow-Origin: *"); // Allow access from any origin
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Allowed HTTP methods
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allowed headers
include '../database/db.php';

// Set response headers to handle JSON
header('Content-Type: application/json');

// Initialize an empty response array
$response = [];

try {
    // SQL query to fetch resident data with reference tables
    $sql = "SELECT 
    r.resident_id, 
    r.first_name, 
    r.last_name, 
    r.middle_name, 
    r.suffix_id, 
    r.gender_id, 
    r.religion_id, 
    r.marital_id, 
    r.status, 
    r.occupation_id,
    r.other_occ_id, 
    r.birthdate, 
    r.address_id, 
    g.gender_name, 
    rl.religion_name, 
    ms.marital_name, 
    CASE 
        WHEN r.occupation_id IS NOT NULL THEN o.occupation_name
        WHEN r.other_occ_id IS NOT NULL THEN oo.occ_name
        ELSE 'Unemployed' 
    END AS occupation_name,
    
    -- Generate the complete address
    CONCAT(
        COALESCE(CONCAT(p.purok_Name, ', '), ''), -- Adding purok
        COALESCE(CONCAT('unit# ', a.address_Unit_Room_Floor_num, ', '), ''),
        COALESCE(CONCAT(a.address_BuildingName, ', '), ''),
        COALESCE(CONCAT('Lot ', a.address_Lot_No, ', '), ''),
        COALESCE(CONCAT('Block ', a.address_Block_No, ', '), ''),
        COALESCE(CONCAT('Phase ', a.address_Phase_No, ', '), ''),
        COALESCE(CONCAT('House# ', a.address_House_No, ', '), ''),
        COALESCE(CONCAT(a.address_Street_Name, ' Street, '), ''),
        COALESCE(CONCAT(a.address_Subdivision, ' Subdivision, '), ''),
        'Lanao' -- Hardcoded barangay name
    ) AS address,

    a.address_Unit_Room_Floor_num, 
    a.address_BuildingName, 
    a.address_Lot_No, 
    a.address_Block_No, 
    a.address_Phase_No, 
    a.address_House_No, 
    a.address_Street_Name, 
    a.address_Subdivision, 
    a.country_ID, 
    a.region_ID, 
    a.province_ID, 
    a.citymun_ID, 
    a.brgy_ID, 
    a.purok_ID
FROM resident r
LEFT JOIN ref_gender g ON r.gender_id = g.gender_id
LEFT JOIN ref_religion rl ON r.religion_id = rl.religion_id
LEFT JOIN ref_marital_status ms ON r.marital_id = ms.marital_ID
LEFT JOIN ref_occupation o ON r.occupation_id = o.occupation_ID
LEFT JOIN other_occupation oo ON r.other_occ_id = oo.other_occ_id 
LEFT JOIN resident_address a ON r.address_id = a.address_ID
LEFT JOIN ref_purok p ON a.purok_ID = p.purok_ID -- Joining to get purok name
WHERE r.status = 'active'";

    // Execute query
    $result = $conn->query($sql);

    // Check for results
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response[] = $row; // Add each row to the response array
        }
        echo json_encode(['success' => true, 'data' => $response]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No active residents found']);
    }

} catch (Exception $e) {
    // Handle exceptions and errors
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

// Close database connection
$conn->close();
?>
