<?php
include "../database/db.php";
$party_id = $_GET['party_id'];
 // Assuming the party_id is passed in the URL.

$query = "SELECT  
    bp.party_id,
    bp.role,
    bp.description AS party_description,
    bp.resident_id,
    bp.non_resident_id,
    -- Resident details
    IF(bp.resident_id IS NOT NULL, 
        CONCAT(r.last_name, ', ', r.first_name, ' ', 
            IFNULL(CONCAT(SUBSTRING(r.middle_name, 1, 1), '.'), ''), 
            ' ', IFNULL(r.suffix_id, '')
        ),
        NULL
    ) AS full_name,
    IF(bp.resident_id IS NOT NULL, g.gender_Name, NULL) AS gender,
    IF(bp.resident_id IS NOT NULL, r.birthdate, NULL) AS birthdate,
    IF(bp.resident_id IS NOT NULL, 
        CONCAT(
            COALESCE(CONCAT(p.purok_Name, ', '), ''),
            COALESCE(CONCAT('unit# ', a.address_Unit_Room_Floor_num, ', '), ''),
            COALESCE(CONCAT(a.address_BuildingName, ', '), ''),
            COALESCE(CONCAT('Lot ', a.address_Lot_No, ', '), ''),
            COALESCE(CONCAT('Block ', a.address_Block_No, ', '), ''),
            COALESCE(CONCAT('Phase ', a.address_Phase_No, ', '), ''),
            COALESCE(CONCAT('House# ', a.address_House_No, ', '), ''),
            COALESCE(CONCAT(a.address_Street_Name, ' Street, '), ''),
            COALESCE(CONCAT(a.address_Subdivision, ' Subdivision, '), ''),
            'Lanao'
        ),
        NULL
    ) AS address,
    -- Non-resident details
    IF(bp.non_resident_id IS NOT NULL, nr.name, NULL) AS non_resident_name,
    IF(bp.non_resident_id IS NOT NULL, rg.gender_Name, NULL) AS non_resident_gender,
    IF(bp.non_resident_id IS NOT NULL, nr.birthdate, NULL) AS non_resident_birthdate,
    IF(bp.non_resident_id IS NOT NULL, nr.address, NULL) AS non_resident_address
FROM blotter_parties bp
LEFT JOIN resident r ON bp.resident_id = r.resident_id
LEFT JOIN ref_gender g ON r.gender_id = g.gender_ID
LEFT JOIN resident_address a ON r.address_id = a.address_ID
LEFT JOIN ref_purok p ON a.purok_ID = p.purok_ID
LEFT JOIN blotter_non_resident nr ON bp.non_resident_id = nr.non_resident_id
LEFT JOIN ref_gender rg ON nr.gender_id = rg.gender_ID
WHERE bp.party_id = ?;
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $party_id);
$stmt->execute();
$result = $stmt->get_result();
$party = $result->fetch_assoc();
?>


<div id="peaceContainer">

<div class="peace">
            <h1>Edit Person</h1>
            <!-- Updated to navigate to a new page instead of opening a pop-up -->
        </div>
        
        <hr>
<form method="POST">
    <input type="hidden" name="party_id" value="<?php echo htmlspecialchars($party['party_id']); ?>">
    <input type="hidden" name="resident_id" value="<?php echo htmlspecialchars($party['resident_id']); ?>">
    <input type="hidden" name="non_resident_id" value="<?php echo htmlspecialchars($party['non_resident_id']); ?>">

    <div id="respondentForm">
        <div class="type">
            <label for="role">Person Type</label>
            <select name="role">
                <option value="complainant" <?php if ($party['role'] === 'complainant') echo 'selected'; ?>>Complainant</option>
                <option value="defendant" <?php if ($party['role'] === 'defendant') echo 'selected'; ?>>Defendant</option>
            </select>
        </div>
    </div>

    <div id="respondentForm">
        <div class="type">
            <label for="full_name">Name</label>
            <input type="text" name="full_name" value="<?php 
                echo htmlspecialchars($party['full_name'] ?? $party['non_resident_name']); 
            ?>" readonly>
        </div>
        <div class="type">
            <label for="gender">Gender</label>
            <select name="gender">
                <option value="">-- Select --</option>
                <option value="Male" <?php 
                    if ($party['gender'] === 'Male' || $party['non_resident_gender'] === 'Male') echo 'selected'; 
                ?>>Male</option>
                <option value="Female" <?php 
                    if ($party['gender'] === 'Female' || $party['non_resident_gender'] === 'Female') echo 'selected'; 
                ?>>Female</option>
            </select>
        </div>
    </div>


    <div id="respondentForm">
        <div class="type">
        <label for="birthdate">Birthdate</label>
        <input type="date" name="birthdate" value="<?php 
            echo htmlspecialchars($party['birthdate'] ?? $party['non_resident_birthdate']); 
        ?>">
        </div>
        <div class="type">
        <label for="address">Address</label>
        <input type="text" name="address" value="<?php 
            echo htmlspecialchars($party['address'] ?? $party['non_resident_address']); 
        ?>" readonly>
        </div>
    </div>

 
    <div id="respondentForm">
        <div class="type">
        <label for="description">Description</label>
        <textarea name="description"><?php echo htmlspecialchars($party['party_description']); ?></textarea>
        </div>
    </div>
    

   

    <button type="submit" id="submit">Save Changes</button>
</form>


</div>


<?php
include "../database/db.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['resident_id'])) {
    // Retrieve form data
    $party_id = $_POST['party_id'];
    $resident_id = $_POST['resident_id'];
    $role = $_POST['role'];
    $description = $_POST['description'];
    $blotter_id = $_GET['blotter_id'];

    // Prepare the update query
    $updateQuery = "UPDATE blotter_parties 
                    SET role = ?, 
                        description = ? 
                    WHERE party_id = ?";
    $stmt = $conn->prepare($updateQuery);
    if (!$stmt) {
        die("Failed to prepare statement: " . $conn->error);
    }

    // Bind parameters to the query
    $stmt->bind_param("ssi", $role, $description, $party_id);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: ../Dashboard/dashboard.php?id=viewPerson&blotter_id=$blotter_id");
        ob_end_flush();
    } else {
        echo "<p>Error updating party details: " . $stmt->error . "</p>";
    }

    // Close the statement
    $stmt->close();
}

?>