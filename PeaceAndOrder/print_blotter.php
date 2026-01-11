<?php
ob_start();
require_once "vendor/autoload.php";

use PhpOffice\PhpWord\TemplateProcessor;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../database/db.php'; // Adjust to your DB connection file

    // Get input variables
    $scheduled_day = $_POST['scheduled_day'];
    $scheduled_month = $_POST['scheduled_month'];
    $scheduled_year = $_POST['scheduled_year'];
    $day_now = date('d');
    $month_now = date('F');
    $year_now = date('Y');
    $time = $_POST['time']; // Assume input is in 'HH:MM' format
$timeObject = DateTime::createFromFormat('H:i', $time);
$formattedTime = $timeObject->format('h:i');
$hour = $timeObject->format('H'); // Get the hour part of the time

// Check if it's AM or PM and set the value of $timeHere accordingly
if ($hour < 11) {
    $timeHere = "buntag"; // AM
} else if($hour < 17) {
    $timeHere = "hapon"; // PM
} else if($hour >= 17) {
    $timeHere = "gabii"; // PM
}
    $title = $_POST['incident_title'];
    $blotter_id = $_POST['blotter_id']; // Passed via POST

    // Fetch all complainants
    $complainantsQuery = "
        SELECT 
            CASE 
                WHEN p.resident_id IS NOT NULL THEN CONCAT(r.first_name, ' ', r.last_name)
                WHEN p.non_resident_id IS NOT NULL THEN n.name
                ELSE 'Unknown Complainant'
            END AS name
        FROM blotter_parties p
        LEFT JOIN resident r ON p.resident_id = r.resident_id
        LEFT JOIN blotter_non_resident n ON p.non_resident_id = n.non_resident_id
        WHERE p.blotter_id = $blotter_id AND (p.role = 'complainant' OR p.role = 'complainant/added')";
    $complainantsResult = $conn->query($complainantsQuery);
    $complainants = [];
    while ($row = $complainantsResult->fetch_assoc()) {
        $complainants[] = $row['name'];
    }

    // Fetch all defendants
    $respondentsQuery = "
        SELECT 
            CASE 
                WHEN p.resident_id IS NOT NULL THEN CONCAT(r.first_name, ' ', r.last_name)
                WHEN p.non_resident_id IS NOT NULL THEN n.name
                ELSE 'Unknown Respondent'
            END AS name
        FROM blotter_parties p
        LEFT JOIN resident r ON p.resident_id = r.resident_id
        LEFT JOIN blotter_non_resident n ON p.non_resident_id = n.non_resident_id
        WHERE p.blotter_id = $blotter_id AND (p.role = 'defendant' OR p.role = 'defendant/added')";
    $respondentsResult = $conn->query($respondentsQuery);
    $respondents = [];
    while ($row = $respondentsResult->fetch_assoc()) {
        $respondents[] = $row['name'];
    }

  
    // Load the Word template
    $templatePath = 'template.docx';
    $templateProcessor = new TemplateProcessor($templatePath);

    // Set static placeholders
    $templateProcessor->setValue('oras', $timeHere);
    $templateProcessor->setValue('time', $formattedTime);
    $templateProcessor->setValue('day', $scheduled_day);
    $templateProcessor->setValue('month', $scheduled_month);
    $templateProcessor->setValue('year', $scheduled_year);
    $templateProcessor->setValue('this_day', $day_now);
    $templateProcessor->setValue('this_month', $month_now);
    $templateProcessor->setValue('this_year', $year_now);
    $templateProcessor->setValue('title', htmlspecialchars($title));

    // Handle complainants (first page)
    $complainantsText = implode(", ", $complainants); // Join names with a comma
    $templateProcessor->setValue('complainants', htmlspecialchars($complainantsText));

    // Handle respondents (second and third pages)
    $respondentsText = implode(", ", $respondents);
    $templateProcessor->setValue('respondents', htmlspecialchars($respondentsText));

    // Duplicate pages if necessary
    if (count($complainants) >= 1) {
        foreach ($complainants as $key => $complainant) {
            $templateProcessor->cloneBlock('complainant_block', count($complainants), true, true);
            $templateProcessor->setValue('complainant'.'#'.$key+1, htmlspecialchars($complainant));
        }
    }

    if (count($respondents) >= 1) {
        $templateProcessor->cloneBlock('respondent_block', count($respondents), true, true);
        foreach ($respondents as $key => $respondent) {
            
            $templateProcessor->setValue('respondent'.'#'.$key+1, htmlspecialchars($respondent));
        }
    }

    $pro_id = uniqid();

    $previewFolderPath = 'previews/';
    // Save the processed document
    $outputPath = $previewFolderPath. 'processed_' . $pro_id .'.docx';
    $templateProcessor->saveAs($outputPath);

    // Output for download
   

    $libreOfficePath = 'C:\\Program Files\\LibreOffice\\program\\soffice.exe'; // Adjust the path if needed
$pdfPath = $previewFolderPath. 'processed_' . $pro_id . '.pdf';
$command = '"' . $libreOfficePath . '" --headless --convert-to pdf --outdir ' . escapeshellarg($previewFolderPath) . ' ' . escapeshellarg($outputPath);

// Execute the command
exec($command, $output, $returnVar);

// Check for errors
if ($returnVar !== 0) {
    die("Error converting DOCX to PDF. Command output: " . implode("\n", $output));
}

echo $pdfPath;
// Check if PDF was created
if (!file_exists($pdfPath)) {
    die("PDF file not created. Check the output for errors.");
}


// Output PDF to the browser
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="GeneratedDocument.pdf"');
readfile($pdfPath);

// Clean up temporary files
unlink($tempTemplatePath);
unlink($processedDocPath);
unlink($pdfPath);



exit;
}
?>
