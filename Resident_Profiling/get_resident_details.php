<?php
include '../database/db.php'; // Include your database connection here\



// Function to calculate age
function calculateAge($birthday) {
    $birthDate = new DateTime($birthday);
    $currentDate = new DateTime();
    $age = $currentDate->diff($birthDate)->y;
    return $age;
}

// Calculate the age


// Output the age



if (isset($_GET['resident_id'])) {
    $resident_id = $_GET['resident_id'];

    // SQL query to fetch resident details
    $sql = "SELECT 
    r.resident_id, 
    CONCAT(r.last_name, ', ', r.first_name, ' ', r.middle_name) AS name, 
    g.gender_Name AS sex, 
    r.suffix_id,
    r.birthdate AS birthday,
    r.phone AS phone, 
    TIMESTAMPDIFF(YEAR, r.birthdate, CURDATE()) AS age, 
    ms.marital_Name AS status, 
    rl.religion_Name AS religion, 
    'Filipino' AS citizenship,  -- Assumed constant
    CONCAT(
        COALESCE(CONCAT(p.purok_Name, ', '), ''), '',  -- Adding purok
        COALESCE(CONCAT('unit#', ' ',a.address_Unit_Room_Floor_num, ', '), ''), '',
        COALESCE(CONCAT(a.address_BuildingName, ', '), ''), '',
        COALESCE(CONCAT('Lot', ' ', a.address_Lot_No, ', '), ''), '',
        COALESCE(CONCAT('Block', ' ', a.address_Block_No, ', '), ''), '',
        COALESCE(CONCAT('Phase', ' ', a.address_Phase_No, ', '), ''), '',
        COALESCE(CONCAT('House#', ' ',a.address_House_No, ', '), ''), '',
        COALESCE(CONCAT(a.address_Street_Name, ' ', 'Street', ', '), ''), '',
        COALESCE(CONCAT(a.address_Subdivision, ' ', 'Subdivision', ', '), ''), 'Lanao'  -- Hardcoded barangay name
    ) AS address,
    rs.occuStat_Name AS occupation_status, 
    CASE 
        WHEN r.occupation_id IS NOT NULL THEN o.occupation_name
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
        ref_occupation o ON r.occupation_id = o.occupation_ID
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
        $age = calculateAge($resident['birthday']);
        $suffix = "";
        switch ($resident['suffix_id']) {
                        case '1':
                            $suffix = "";
                            break;
                        case '2':
                            $suffix = ", Jr.";
                            break;
                        case '3':
                            $suffix = ", Sr.";
                            break;
                        
                        default:
                            # code...
                            break;
                    }
        $response = [
            'resident_id' => $resident['resident_id'],
            'name' => $resident['name']. $suffix,
            'sex' => $resident['sex'],
            'birthday' => $resident['birthday'],
            'age' => $age,
            'phone' => $resident['phone'],
            'status' => $resident['status'],
            'religion' => $resident['religion'],
            'citizenship' => $resident['citizenship'],
            'address' => $resident['address'],
            'occupation_status' => $resident['occupation_status'],
            'occupation' => $resident['occupation_name']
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
