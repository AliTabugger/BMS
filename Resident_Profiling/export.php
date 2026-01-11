<?php
include '../database/db.php'; // Database connection

// Set headers to indicate a file download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=residents_export.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Add column headers to the CSV
fputcsv($output, [
    'Resident ID', 'Full Name', 'Gender', 'Religion', 'Civil Status',
    'House No.', 'Purok', 'Occupation', 'Country ID', 'Region ID', 'Province ID',
    'City/Municipality ID', 'Barangay ID'
]);

// Fetch data from the database
$sql = "SELECT 
    r.resident_id, 
    r.first_name, 
    r.last_name, 
    r.middle_name, 
    r.suffix_id, 
    g.gender_name, 
    rl.religion_name, 
    ms.marital_name, 
    CASE 
        WHEN r.occupation_id IS NOT NULL THEN o.occupation_name
        WHEN r.other_occ_id IS NOT NULL THEN oo.occ_name
        ELSE 'Unemployed'
    END AS occupation_name,
    a.address_House_No, 
    a.purok_ID, 
    a.country_ID, 
    a.region_ID, 
    a.province_ID, 
    a.citymun_ID, 
    a.brgy_ID
FROM resident r
LEFT JOIN ref_gender g ON r.gender_id = g.gender_id
LEFT JOIN ref_religion rl ON r.religion_id = rl.religion_id
LEFT JOIN ref_marital_status ms ON r.marital_id = ms.marital_ID
LEFT JOIN ref_occupation o ON r.occupation_id = o.occupation_ID
LEFT JOIN other_occupation oo ON r.other_occ_id = oo.other_occ_id
LEFT JOIN resident_address a ON r.address_id = a.address_ID";

$result = $conn->query($sql);

// Loop through the rows and write to the CSV
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Construct full name with suffix
        $suffix = '';
        switch ($row['suffix_id']) {
            case '2': $suffix = 'Jr.'; break;
            case '3': $suffix = 'Sr.'; break;
        }
        $fullName = $row['last_name'] . ', ' . $row['first_name'] . ' ' . 
                    ($row['middle_name'] ? substr($row['middle_name'], 0, 1) . '.' : '') . 
                    ' ' . $suffix;

        // Write data to CSV
        fputcsv($output, [
            $row['resident_id'], 
            $fullName, 
            $row['gender_name'], 
            $row['religion_name'], 
            $row['marital_name'], 
            $row['address_House_No'], 
            "Purok " . $row['purok_ID'], 
            $row['occupation_name'], 
            $row['country_ID'], 
            $row['region_ID'], 
            $row['province_ID'], 
            $row['citymun_ID'], 
            $row['brgy_ID']
        ]);
    }
}

// Close the output stream
fclose($output);
exit();
?>
