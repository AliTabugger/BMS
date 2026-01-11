<?php
include '../database/db.php'; // Include database connection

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
WHERE status = 'active';";

// Execute query
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    // Fetch all rows as an associative array
    $residents = $result->fetch_all(MYSQLI_ASSOC);
    
    // Return JSON response
    echo json_encode([
        "status" => "success",
        "data" => $residents
    ]);
} else {
    // If the query fails, return an error message
    echo json_encode([
        "status" => "error",
        "message" => "Failed to fetch resident data"
    ]);
}

?>
