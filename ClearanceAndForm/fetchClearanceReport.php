<?php
include '../database/db.php';

$type = $_GET['type'];
$response = [
    "headers" => [],
    "rows" => [],
    "totals" => [] // Add totals array
];

switch ($type) {
    case "document_release_summary":
        $query = "SELECT f.form_name AS document_type, COUNT(fr.release_id) AS total_releases 
                  FROM form_release fr 
                  JOIN form f ON fr.form_id = f.form_id 
                  GROUP BY f.form_name 
                  ORDER BY total_releases DESC";
        $response["headers"] = ["Document Type", "Total Releases"];
        break;

    case "revenue":
        $query = "SELECT f.form_name AS document_type, SUM(f.form_price) AS total_revenue 
                  FROM form_release fr 
                  JOIN form f ON fr.form_id = f.form_id 
                  GROUP BY f.form_name 
                  ORDER BY total_revenue DESC";
        $response["headers"] = ["Document Type", "Total Revenue"];
        break;

    case "document_issuance":
        $query = "SELECT fr.release_id, CONCAT(r.first_name, ' ', r.last_name) AS resident_name, f.form_name AS document_type, fr.release_date 
                  FROM form_release fr 
                  JOIN resident r ON fr.resident_id = r.resident_id 
                  JOIN form f ON fr.form_id = f.form_id 
                  ORDER BY fr.release_date DESC";
        $response["headers"] = ["Release ID", "Resident Name", "Document Type", "Release Date"];
        break;

    case "daily":
        $query = "SELECT DATE(fr.release_date) AS release_date, COUNT(fr.release_id) AS total_releases, SUM(f.form_price) AS total_revenue 
                  FROM form_release fr 
                  JOIN form f ON fr.form_id = f.form_id 
                  GROUP BY DATE(fr.release_date) 
                  ORDER BY release_date DESC";
        $response["headers"] = ["Release Date", "Total Releases", "Total Revenue"];
        break;

    case "monthly":
        $query = "SELECT DATE_FORMAT(fr.release_date, '%Y-%m') AS release_month, COUNT(fr.release_id) AS total_releases, SUM(f.form_price) AS total_revenue 
                  FROM form_release fr 
                  JOIN form f ON fr.form_id = f.form_id 
                  GROUP BY DATE_FORMAT(fr.release_date, '%Y-%m') 
                  ORDER BY release_month DESC";
        $response["headers"] = ["Release Month", "Total Releases", "Total Revenue"];
        break;

    default:
        echo json_encode($response);
        exit;
}

// Execute query and fetch results
$result = mysqli_query($conn, $query);
if ($result) {
    $totals = array_fill(0, count($response["headers"]), 0);

    while ($row = mysqli_fetch_assoc($result)) {
        $response["rows"][] = array_values($row);
        // Compute totals
        foreach (array_values($row) as $i => $value) {
            if (is_numeric($value)) {
                $totals[$i] += $value;
            }
        }
    }

    // Add totals row for relevant report types
    if (in_array($type, ["document_release_summary", "revenue", "daily", "monthly"])) {
        $totals[0] = "Total"; // Set label for the first column
        $response["totals"] = $totals;
    }
}

echo json_encode($response);
?>
