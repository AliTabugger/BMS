<?php
include '../database/db.php';

$sortBy = $_GET['sortBy'] ?? 'last_name'; // Default sort by last name
$validSortColumns = [
    'last_name',
    'gender_name',
    'religion_name',
    'marital_name',
    'address_House_No',
    'purok_ID',
    'occupation_name'
];

if (!in_array($sortBy, $validSortColumns)) {
    $sortBy = 'last_name'; // Fallback to a safe column
}

$sql = "SELECT 
    r.resident_id,
    r.last_name,
    r.first_name,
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
    a.purok_ID
FROM resident r
LEFT JOIN ref_gender g ON r.gender_id = g.gender_id
LEFT JOIN ref_religion rl ON r.religion_id = rl.religion_id
LEFT JOIN ref_marital_status ms ON r.marital_id = ms.marital_ID
LEFT JOIN ref_occupation o ON r.occupation_id = o.occupation_ID
LEFT JOIN other_occupation oo ON r.other_occ_id = oo.other_occ_id
LEFT JOIN resident_address a ON r.address_id = a.address_ID
WHERE r.status = 'active'
ORDER BY $sortBy ASC"; // Dynamic sorting

$result = $conn->query($sql);

$residents = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $suffix = match ($row['suffix_id']) {
            '2' => 'Jr.',
            '3' => 'Sr.',
            default => ''
        };
        $fullName = $row['last_name'] . ', ' . $row['first_name'] . ' ' . ($row['middle_name'] ? substr($row['middle_name'], 0, 1) . '.' : '') . ' ' . $suffix;

        $residents[] = [
            'resident_id' => $row['resident_id'],
            'fullName' => $fullName,
            'gender_name' => $row['gender_name'],
            'religion_name' => $row['religion_name'],
            'marital_name' => $row['marital_name'],
            'address_House_No' => $row['address_House_No'],
            'purok_ID' => $row['purok_ID'],
            'occupation_name' => $row['occupation_name']
        ];
    }
}

echo json_encode($residents);
?>
