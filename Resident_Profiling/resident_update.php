<?php
header("Access-Control-Allow-Origin: *"); // Allow access from any origin
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Allowed HTTP methods
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allowed headers
include '../database/db.php'; // Include your database connection here

if (isset($_GET['resident_id'])) {
    $resident_id = $_GET['resident_id'];

    // SQL query to fetch resident details with individual name components and address components
    $sql = "SELECT 
        r.resident_id, 
        r.last_name AS last_name, 
        r.first_name AS first_name, 
        r.middle_name AS middle_name,
        r.phone AS phone, 
        r.suffix_id AS suffix,
        r.status as resident_status,
        r.gender_id,
        g.gender_Name AS sex, 
        r.birthdate AS birthdate, 
        TIMESTAMPDIFF(YEAR, r.birthdate, CURDATE()) AS age, 
        ms.marital_ID AS status, 
        rl.religion_ID AS religion, 
        'Filipino' AS citizenship,  -- Assumed constant
        p.purok_ID AS purok,  -- Separate variable for Purok
        a.address_Unit_Room_Floor_num AS unit_room_floor,  -- Separate variable for Unit/Room/Floor
        a.address_BuildingName AS building_name,  -- Separate variable for Building Name
        a.address_Lot_No AS lot_number,  -- Separate variable for Lot No
        a.address_Block_No AS block_number,  -- Separate variable for Block No
        a.address_Phase_No AS phase_number,  -- Separate variable for Phase No
        a.address_House_No AS house_number,  -- Separate variable for House No
        a.address_Street_Name AS street_name,  -- Separate variable for Street Name
        a.address_Subdivision AS subdivision,-- Separate variable for Subdivision
        a.addressType_ID AS adrress_type,
        'Lanao' AS barangay,  -- Hardcoded barangay name
        rs.occuStat_ID AS occupation_status,
        r.occupation_id,
        CASE 
        WHEN r.occupation_id IS NOT NULL THEN NULL
        WHEN r.other_occ_id IS NOT NULL THEN oo.occ_name
        ELSE 'Unemployed' -- Default or fallback occupation name
        END AS occupation_name 
    FROM 
        resident r
    LEFT JOIN 
        ref_gender g ON r.gender_id = g.gender_ID
    LEFT JOIN 
        ref_religion rl ON r.religion_id = rl.religion_ID
    LEFT JOIN 
        ref_marital_status ms ON r.marital_id = ms.marital_ID
    LEFT JOIN 
        resident_address a ON r.address_id = a.address_ID
    LEFT JOIN 
        other_occupation oo ON r.other_occ_id = oo.other_occ_id
    LEFT JOIN 
        ref_occupation_status rs ON r.occupation_status_id = rs.occuStat_ID
    LEFT JOIN 
        ref_purok p ON a.purok_id = p.purok_ID  -- Join with the purok table
    WHERE 
        r.resident_id = '$resident_id';
    ";

    // Execute query
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $resident = mysqli_fetch_assoc($result);

        // Concatenate the name parts in PHP
        $full_name = trim($resident['last_name'] . ', ' . $resident['first_name'] . ' ' . 
                          (!empty($resident['middle_name']) ? substr($resident['middle_name'], 0, 1) . '.' : '') . ' ' . 
                          (!empty($resident['suffix']) ? $resident['suffix'] : ''));

        // Prepare the address components
        $address = [
            'purok' => $resident['purok'],
            'unit_room_floor' => $resident['unit_room_floor'],
            'building_name' => $resident['building_name'],
            'lot_number' => $resident['lot_number'],
            'block_number' => $resident['block_number'],
            'phase_number' => $resident['phase_number'],
            'house_number' => $resident['house_number'],
            'street_name' => $resident['street_name'],
            'subdivision' => $resident['subdivision'],
            'barangay' => $resident['barangay'],
            'address_type' => $resident['adrress_type']  // Hardcoded barangay name
        ];

        // Prepare the response as an associative array
        $response = [
            'resident_id' => $resident_id,
            'first_name' => $resident['first_name'],
            'middle_name' => $resident['middle_name'],
            'last_name' => $resident['last_name'],
            'suffix' => $resident['suffix'],
            'sex' => $resident['sex'],
            'birthday' => $resident['birthdate'],
            'age' => $resident['age'],
            'status' => $resident['status'],
            'resident_status' => $resident['resident_status'],
            'religion' => $resident['religion'],
            'citizenship' => $resident['citizenship'],
            'phone' => $resident['phone'],
            'address' => $address,  // Include the address array
            'occupation_status' => $resident['occupation_status'],
            'occupation' => $resident['occupation_name'],
            'occupation_id' => $resident['occupation_id'],
            'full_name' => $full_name, // Add the full name
            'gender_id' => $resident['gender_id']
        ];

        // Send the response as JSON
        echo json_encode($response);
    } else {
        // Resident not found
        echo json_encode(['error' => 'Resident not found']);
    }
} else {
    // Resident ID not provided
    echo json_encode(['error' => 'No resident ID provided']);
}
?>
