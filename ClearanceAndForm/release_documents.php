<?php
session_start();
include '../database/db.php';
require_once 'vendor/autoload.php';

$role = $_SESSION['role'];
$lname = $_SESSION['last_name'];
$fname = $_SESSION['first_name'];
$official = "$fname $lname";

use setasign\Fpdi\Fpdi;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_ids'])) {

    // Array of request IDs
    $requestIds = $_POST['request_ids'];

    // Convert the array to a string for the SQL query
    $requestIdPlaceholders = implode(',', array_fill(0, count($requestIds), '?'));

    // Step 1: Fetch PDFs, resident_id, form_id, and request_id from form_request
    $sql = "SELECT r.resident_id, f.form_id, fr.document, r.request_id
            FROM form_request r
            JOIN form f ON r.form_id = f.form_id
            LEFT JOIN form_request fr ON r.request_id = fr.request_id
            WHERE r.request_id IN ($requestIdPlaceholders) AND fr.document IS NOT NULL";
    $stmt = $conn->prepare($sql);

    // Bind parameters dynamically
    $stmt->bind_param(str_repeat('i', count($requestIds)), ...$requestIds);
    $stmt->execute();
    $result = $stmt->get_result();

    $requestIdsWithDetails = [];
    while ($row = $result->fetch_assoc()) {
        // Collect resident_id, form_id, document, and request_id for each PDF
        $requestIdsWithDetails[] = [
            'resident_id' => $row['resident_id'],
            'form_id' => $row['form_id'],
            'document' => $row['document'],
            'request_id' => $row['request_id']
        ];
    }

    if (empty($requestIdsWithDetails)) {
        die("No PDFs found for the specified request IDs.");
    }

    // Step 2: Create a new PDF instance for merging
    $mergedPdf = new Fpdi();

    // Step 3: Loop through each document and add its pages to the merged document
    foreach ($requestIdsWithDetails as $details) {
        $pdfBlob = $details['document'];

        // Create a temporary file for the BLOB data
        $tempFile = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($tempFile, $pdfBlob);

        // Add the PDF to the merged document
        $pageCount = $mergedPdf->setSourceFile($tempFile);
        for ($i = 1; $i <= $pageCount; $i++) {
            $mergedPdf->AddPage();
            $templateId = $mergedPdf->importPage($i);
            $mergedPdf->useTemplate($templateId);
        }

        // Generate the PDF for individual document release
        $individualPdf = new Fpdi();
        $individualPageCount = $individualPdf->setSourceFile($tempFile);
        for ($j = 1; $j <= $individualPageCount; $j++) {
            $individualPdf->AddPage();
            $templateId = $individualPdf->importPage($j);
            $individualPdf->useTemplate($templateId);
        }

        $individualPdfContent = $individualPdf->Output('S'); // Output individual PDF as a string

        // Update solo_parent if needed
        if ($details['form_id'] == 4) {
            $stmtSolo = $conn->prepare("UPDATE resident SET solo_parent = ? WHERE resident_id = ?");
            $soloParent = 1; // Value to set for solo_parent
            $stmtSolo->bind_param("ii", $soloParent, $details['resident_id']);
            $stmtSolo->execute();
            $stmtSolo->close();
        }

        // Insert into form_release table for each request_id
        $insertSql = "INSERT INTO form_release (resident_id, form_id, release_date, release_by, document) 
                      VALUES (?, ?, NOW(), ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param('iiss', $details['resident_id'], $details['form_id'], $official, $individualPdfContent);

        if (!$insertStmt->execute()) {
            echo "Error inserting form release for request_id " . $details['request_id'] . ": " . $insertStmt->error;
        }

        // Delete the corresponding record from form_request
        $deleteSql = "DELETE FROM form_request WHERE request_id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param('i', $details['request_id']);

        if (!$deleteStmt->execute()) {
            echo "Error deleting form request for request_id " . $details['request_id'] . ": " . $deleteStmt->error;
        }

        // Remove the temporary file
        unlink($tempFile);
    }

    // Step 6: Output the merged PDF to the browser in a new tab
    $mergedPdf->Output('I', 'merged_document.pdf'); // 'I' for inline display, 'D' for download

    $_SESSION["released"] = "yes";
}
?>
