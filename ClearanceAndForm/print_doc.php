<?php
ob_start();
session_start();
$role = $_SESSION['role'];
$lname = $_SESSION['last_name'];
$fname = $_SESSION['first_name'];
$officialName = "$fname $lname";

require_once "vendor/autoload.php"; // Ensure libraries are included

use PhpOffice\PhpWord\TemplateProcessor;


if ($_POST['residentInput'] == '') {
    include "../alert/alert.php";

    // Output the JavaScript to show the popup
    echo '<script>
            showPopup("Non-Resident", "You can\'t request for non-residents");
            setTimeout(function() {
                // After the alert, redirect to the clearance page
                window.location.href = "../Dashboard/dashboard.php?id=clearance";
            }, 2000); // Delay the redirection for 2 seconds to allow popup visibility
          </script>';

    // Stop further PHP execution
    exit();
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $clearanceSelect = $_POST["clearanceSelect"];
    $residentInput = $_POST["residentInput"];

    switch ($clearanceSelect) {
        case 1:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $civilStatus = $_POST["civilStatus"];
            $day = $_POST["day"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            $purpose = $_POST["purpose"];
            break;
        case 2:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $civilStatus = $_POST["civilStatus"];
            $day = $_POST["day"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            break;
        case 3:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $trade_name = $_POST["trade_name"];
            $day = $_POST["day"];
            $business_type = $_POST["business_type"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            $valid_till = $_POST["valid_till"]; // Assumes 'valid_till' is in 'YYYY-MM-DD' format
            $date = new DateTime($valid_till);
            $valid_till_words = $date->format('jS F Y'); // e.g., "15th August 2025"

            break;
        case 4:
            $name = $_POST["name"];
            $civilStatus = $_POST["civilStatus"];
            $parent_age = $_POST["parent_age"];
            $address = $_POST["address"];
            $child_name = $_POST["child_name"];
            $child_age = $_POST["child_age"];
            $official_name = $_POST["official_name"];
            $genderID = $_POST["genderID"];
            $day = $_POST["day"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            $issue_date = $_POST["issue_date"]; // Replace with the actual date input

// Convert to desired format
            $date = new DateTime($issue_date);
            $formattedIssueDate = $date->format('F j, Y');
            break;
        case 5:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $civilStatus = $_POST["civilStatus"];
            $day = $_POST["day"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            break;
        case 6:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $civilStatus = $_POST["civilStatus"];
            $day = $_POST["day"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            $name_var2 = $_POST["name_var2"];
            break;
        case 7:
            $name = $_POST["name"];
            $address = $_POST["address"];
            $civilStatus = $_POST["civilStatus"];
            $day = $_POST["day"];
            $business_type = $_POST["business_type"];
            $genderID = $_POST["genderID"];
            $month = $_POST["month"];
            $year = $_POST["year"];
            $purpose = $_POST["purpose"];
            $word_income = $_POST["word_income"];
            $number = $_POST["number"];
            break;
        
        default:
            break;
    }
    

    $civilStatusOptions = [
        1 => "Single",
        2 => "Married",
        3 => "Widow/er",
        4 => "Legally Separated",
        5 => "Annulled"
    ];

    $genderOptions = [
        1 => [ // Default
            1 => "He",
            2 => "She"
        ],
        2 => [ // Case 2: Objective pronouns
            1 => "him",
            2 => "her"
        ],
        3 => [ // Case 3: Lowercase subjective pronouns
            1 => "he",
            2 => "she"
        ],

        5 => [ // Case 3: Lowercase subjective pronouns
            1 => "he",
            2 => "she"
        ]
    ];
    
    // Default to case 1 pronouns if $clearanceSelect is not in the array
    $currentGender = $genderOptions[$clearanceSelect] ?? $genderOptions[1];

    $sub_pro = $genderID == 1 ? "He" : "She";

    $obj_pro = $genderID == 1 ? "his" : "her";

    $aww_pro = $genderID == 1 ? "him" : "her";
    
    // Access the selected pronoun
    $pronoun = $currentGender[$genderID];
    

    // Database connection
    include '../database/db.php'; // Ensure the correct path to your DB file

    // Fetch template data
    $stmt = $conn->prepare("SELECT document FROM form WHERE form_id = ? LIMIT 1");
    $stmt->bind_param("i", $templateId);
    $templateId = $clearanceSelect; // Adjust to the correct template ID
    $stmt->execute();
    $stmt->bind_result($templateData);
    $stmt->fetch();
    $stmt->close();

    if (!$templateData) {
        die("Template not found in the database.");
    }

    // Save template temporarily
    $tempTemplatePath = tempnam(sys_get_temp_dir(), 'template') . '.docx';
    file_put_contents($tempTemplatePath, $templateData);

    // Process the template
    switch ($clearanceSelect) {
        case 1:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('pronoun', htmlspecialchars($pronoun));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('purpose', htmlspecialchars($purpose));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            
            break;
    
        case 2:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            $templateProcessor->setValue('pronoun', htmlspecialchars($pronoun));
            break;
    
        case 3:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('trade_name', htmlspecialchars($trade_name));
            $templateProcessor->setValue('business_type', htmlspecialchars($business_type));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            $templateProcessor->setValue('valid_till', htmlspecialchars($valid_till_words));
            $templateProcessor->setValue('pronoun', htmlspecialchars($pronoun));
            break;
    
            case 4:
                $templateProcessor = new TemplateProcessor($tempTemplatePath);
            
                // Process parent information
                $templateProcessor->setValue('name', htmlspecialchars($name));
                $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
                $templateProcessor->setValue('parent_age', htmlspecialchars($parent_age));
                $templateProcessor->setValue('address', htmlspecialchars($address));
                $templateProcessor->setValue('official_name', htmlspecialchars($official_name));
                $templateProcessor->setValue('day', htmlspecialchars($day));
                $templateProcessor->setValue('month', htmlspecialchars($month));
                $templateProcessor->setValue('obj_pro', htmlspecialchars($obj_pro));
                $templateProcessor->setValue('sub_pro', htmlspecialchars($sub_pro));
                $templateProcessor->setValue('year', htmlspecialchars($year));
                $templateProcessor->setValue('issue_date', htmlspecialchars($formattedIssueDate));
            
                // Combine children data with newlines, skipping null or empty values
                $childrenDetails = '';
                foreach ($child_name as $index => $child) {
                    $childName = trim($child);
                    $childAge = trim($child_age[$index] ?? '');
            
                    // Skip empty names or ages
                    if ($childName === '' || $childAge === '') {
                        continue;
                    }
            
                    $childrenDetails .= htmlspecialchars($childName) . ', ' . htmlspecialchars($childAge) .  ' years old' .  ', '. "\n"; // Add newline
                }
            
                // Add children details to the template
                $templateProcessor->setValue('children_details', nl2br($childrenDetails));
            
                break;
            
    
        case 5:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('obj_pro', htmlspecialchars($aww_pro));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            $templateProcessor->setValue('pronoun', htmlspecialchars($pronoun));
            break;
    
        case 6:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            $templateProcessor->setValue('pronoun', htmlspecialchars($gender[$genderID]));
            $templateProcessor->setValue('name_var2', htmlspecialchars($name_var2));
            break;
    
        case 7:
            $templateProcessor = new TemplateProcessor($tempTemplatePath);
            $templateProcessor->setValue('name', htmlspecialchars($name));
            $templateProcessor->setValue('civil_status', htmlspecialchars($civilStatusOptions[$civilStatus]));
            $templateProcessor->setValue('address', htmlspecialchars($address));
            $templateProcessor->setValue('business_type', htmlspecialchars($business_type));
            $templateProcessor->setValue('day', htmlspecialchars($day));
            $templateProcessor->setValue('month', htmlspecialchars($month));
            $templateProcessor->setValue('year', htmlspecialchars($year));
            $templateProcessor->setValue('pronoun', htmlspecialchars($gender[$genderID]));
            $templateProcessor->setValue('purpose', htmlspecialchars($purpose));
            $templateProcessor->setValue('word_income', htmlspecialchars($word_income));
            $templateProcessor->setValue('number', htmlspecialchars($number));
            break;
    
        default:
            // Handle cases not specified
            break;
    }
    

    // Define the path to save the processed DOCX in the 'previews' folder
    $previewFolderPath = 'previews/';
    if (!file_exists($previewFolderPath)) {
        mkdir($previewFolderPath, 0777, true); // Create the folder if it doesn't exist
    }

    $pro_id = uniqid();

    $processedDocPath = $previewFolderPath . 'processed_' . $pro_id . '.docx';
    $templateProcessor->saveAs($processedDocPath);

    // Convert DOCX to PDF using LibreOffice
    $libreOfficePath = 'C:\\Program Files\\LibreOffice\\program\\soffice.exe'; // Adjust the path if needed
$pdfPath = $previewFolderPath . 'processed_' . $pro_id . '.pdf';
$command = '"' . $libreOfficePath . '" --headless --convert-to pdf --outdir ' . escapeshellarg($previewFolderPath) . ' ' . escapeshellarg($processedDocPath);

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


// Read the binary content of the PDF file
$documentContent = file_get_contents($pdfPath);

// Convert to base64 for storage (if necessary) or store directly as a BLOB
// Example assumes the `document` column is of type BLOB
$status = 0; // Default status

$stmt = $conn->prepare("INSERT INTO form_request (resident_id, form_id, request_date, status, request_by, document) VALUES (?, ?, NOW(), ?, ?, ?)");
$stmt->bind_param("iiisb", $residentInput, $clearanceSelect, $status, $officialName, $null);

// Send the document content as a parameter
$stmt->send_long_data(4, $documentContent);

if ($stmt->execute()) {
    $last_inserted = $stmt->insert_id;

    // Insert into purpose table if `purpose` is provided
    if (!empty($purpose)) {
        $stmt2 = $conn->prepare("INSERT INTO purpose (purpose_name, request_id) VALUES (?, ?)");
        $stmt2->bind_param("si", $purpose, $last_inserted);
        if (!$stmt2->execute()) {
            die("Error inserting into purpose table: " . $stmt2->error);
        }
        $stmt2->close();
    }

    echo "Request and purpose successfully recorded.";
} else {
    die("Error inserting into form_request table: " . $stmt->error);
}



// Output PDF to the browser
header('Location: ../Dashboard/dashboard.php?id=clearance&alert=doc');


// Clean up temporary files
unlink($tempTemplatePath);
unlink($processedDocPath);
unlink($pdfPath);



exit;

}
