<?php
include '../database/db.php';

$query = "SELECT
            CASE
              WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) <= 2 THEN 'Infants (0-2)'
              WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 3 AND 12 THEN 'Children (3-12)'
              WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 13 AND 19 THEN 'Teens (13-19)'
              WHEN TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 20 AND 59 THEN 'Adults (20-59)'
              ELSE 'Seniors (60+)'
            END AS age_group,
            COUNT(*) AS total_residents
          FROM resident
          GROUP BY age_group";

$result = $conn->query($query);

$age_groups = [];
$resident_counts = [];

while ($row = $result->fetch_assoc()) {
    $age_groups[] = $row['age_group'];
    $resident_counts[] = $row['total_residents'];
}

echo json_encode([
    'labels' => $age_groups,
    'data' => $resident_counts
]);
?>
