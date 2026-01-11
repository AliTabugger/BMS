<?php
include '../database/db.php'; // Adjust to your DB connection script


  session_start();
  $officialID = $_SESSION['official_id'];
  $role_id = $_SESSION['role_id'];

$query = "SELECT 
    a.announcement_id, 
    a.title, 
    a.content, 
    a.img, 
    a.created_date, 
    a.created_by, 
    GROUP_CONCAT(DISTINCT ar.receiver_id) AS receiver_ids, -- Combine all receiver IDs
    GROUP_CONCAT(DISTINCT r.role_name) AS roles, -- Combine all roles
    ar.is_notified -- Optional: You can decide how to handle this column
FROM 
    announcements a
LEFT JOIN 
    announcement_receiver ar 
ON 
    a.announcement_id = ar.announcement_id
LEFT JOIN 
    role r 
ON 
    ar.official_id = r.role_id
WHERE 
    a.created_by = ? 
    OR r.role_id = ?
GROUP BY 
    a.announcement_id, a.title, a.content, a.img, a.created_date, a.created_by, ar.is_notified
ORDER BY 
    a.created_date DESC;
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $officialID, $role_id); // Assuming session variables are set
$stmt->execute();
$result = $stmt->get_result();

$announcements = [];
while ($row = $result->fetch_assoc()) {
    $row['img'] = $row['img'] ? 'data:image/jpeg;base64,' . base64_encode($row['img']) : null; // Convert BLOB to base64
    $announcements[] = $row;
}

echo json_encode($announcements);
$stmt->close();
$conn->close();
?>
