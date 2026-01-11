<?php
include "../database/db.php";

if (isset($_GET['blotter_id'])) {
    $blotterID = $_GET['blotter_id'];

    // Query the blotter table to fetch the existing details
    $sql = "SELECT 
        b.incident_title, 
        b.incident_date, 
        b.incident_time, 
        b.location, 
        b.description AS narrative,  
        b.blotter_type_id, 
        bd.dispute_type AS caseType,
        -- Complainant details
        cp.resident_id AS complainantID,
        cp.description AS complainantDescription,
        IF(cp.resident_id IS NOT NULL, 
            CONCAT(
                r.last_name, ', ', r.first_name, ' ',
                IFNULL(CONCAT(SUBSTRING(r.middle_name, 1, 1), '.'), ''),
                ' ', IFNULL(r.suffix_id, '')
            ), 
            cr.name
        ) AS complainantName,
        IF(cp.resident_id IS NOT NULL, g.gender_Name, cr.gender_id) AS complainantGender,
        IF(cp.resident_id IS NOT NULL, r.birthdate, cr.birthdate) AS complainantDate,
        IF(cp.resident_id IS NOT NULL, r.phone, cr.phone) AS cPhone,
        IF(cp.resident_id IS NOT NULL, 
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
            cr.address
        ) AS complainantAddress,
        -- Defendant details
        dp.resident_id AS defendantID,
        dp.description AS defendantDescription,
        IF(dp.resident_id IS NOT NULL, 
            CONCAT(
                dr.last_name, ', ', dr.first_name, ' ',
                IFNULL(CONCAT(SUBSTRING(dr.middle_name, 1, 1), '.'), ''),
                ' ', IFNULL(dr.suffix_id, '')
            ), 
            d_nr.name
        ) AS defendantName,
        IF(dp.resident_id IS NOT NULL, rg.gender_Name, d_nr.gender_id) AS defendantGender,
        IF(dp.resident_id IS NOT NULL, dr.birthdate, d_nr.birthdate) AS defendantDate,
        IF(dp.resident_id IS NOT NULL, dr.phone, d_nr.phone) AS dPhone,
        IF(dp.resident_id IS NOT NULL, 
            CONCAT(
                COALESCE(CONCAT(dp_p.purok_Name, ', '), ''),
                COALESCE(CONCAT('unit# ', dp_a.address_Unit_Room_Floor_num, ', '), ''),
                COALESCE(CONCAT(dp_a.address_BuildingName, ', '), ''),
                COALESCE(CONCAT('Lot ', dp_a.address_Lot_No, ', '), ''),
                COALESCE(CONCAT('Block ', dp_a.address_Block_No, ', '), ''),
                COALESCE(CONCAT('Phase ', dp_a.address_Phase_No, ', '), ''),
                COALESCE(CONCAT('House# ', dp_a.address_House_No, ', '), ''),
                COALESCE(CONCAT(dp_a.address_Street_Name, ' Street, '), ''),
                COALESCE(CONCAT(dp_a.address_Subdivision, ' Subdivision, '), ''),
                'Lanao'
            ),
            d_nr.address
        ) AS defendantAddress
    FROM blotter b
    LEFT JOIN blotter_dispute bd ON b.blotter_id = bd.blotter_id
    LEFT JOIN blotter_parties cp ON b.blotter_id = cp.blotter_id AND cp.role = 'complainant'
    LEFT JOIN resident r ON cp.resident_id = r.resident_id
    LEFT JOIN ref_gender g ON r.gender_id = g.gender_ID
    LEFT JOIN resident_address a ON r.address_id = a.address_ID
    LEFT JOIN ref_purok p ON a.purok_ID = p.purok_ID
    LEFT JOIN blotter_non_resident cr ON cp.non_resident_id = cr.non_resident_id
    LEFT JOIN blotter_parties dp ON b.blotter_id = dp.blotter_id AND dp.role = 'defendant'
    LEFT JOIN resident dr ON dp.resident_id = dr.resident_id
    LEFT JOIN ref_gender rg ON dr.gender_id = rg.gender_ID
    LEFT JOIN resident_address dp_a ON dr.address_id = dp_a.address_ID
    LEFT JOIN ref_purok dp_p ON dp_a.purok_ID = dp_p.purok_ID
    LEFT JOIN blotter_non_resident d_nr ON dp.non_resident_id = d_nr.non_resident_id
    WHERE b.blotter_id = '$blotterID';
    ";
    

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Blotter details
        $incidentTitle = $row['incident_title'];
        $dateOfIncident = $row['incident_date'];
        $timeOfIncident = $row['incident_time'];
        $locationOfIncident = $row['location'];
        $narrative = $row['narrative'];
        $blotterType = $row['blotter_type_id'];
        $caseType = $row['caseType'];

        // Complainant details
        $complainantID = $row['complainantID'];
        $complainantDescription = $row['complainantDescription'];
        $complainantName = $row['complainantName'];
        $complainantGender = $row['complainantGender'];
        $complainantPhone = $row['cPhone'];
        $complainantDate = $row['complainantDate'];
        $complainantAddress = $row['complainantAddress'];

        // Defendant details
        $defendantID = $row['defendantID'];
        $defendantDescription = $row['defendantDescription'];
        $defendantName = $row['defendantName'];
        $defendantGender = $row['defendantGender'];
        $defendantPhone = $row['dPhone'];
        $defendantDate = $row['defendantDate'];
        $defendantAddress = $row['defendantAddress'];
    } else {
        echo "<script>alert('An error occurred!');</script>";
        echo "No blotter found with the provided ID.";
        exit;
    }
} else {
    echo "<script>alert('An error occurred! Yati');</script>";
    echo "Blotter ID is required.";
    exit;
}





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve posted data
    $blotterID = $_GET['blotter_id']; // Existing blotter ID to update
    $statusID = $_POST['status']; // Status ID from the form
    $complainantID = $_POST['complainantID'] == "" ? 0 : $_POST['complainantID'];
    $complainantType = $_POST['complainType']; // Resident or Non-Resident
    $complainantName = $_POST['complainantName'];
    $complainantGender = $_POST['complainantGender'];
    $complainantPhone = $_POST['complainantPhone'];
    $complainantDate = $_POST['complainantDate'];
    $complainantAddress = $_POST['complainantAddress'];
    $complainantDescription = $_POST['complainantDescription'];

    $defendantID = $_POST['defendantID'] == "" ? 0 : $_POST['defendantID'];
    $defendantType = $_POST['defendantType']; // Resident or Non-Resident
    $defendantName = $_POST['defendantName'];
    $defendantGender = $_POST['defendantGender'];
    $defendantPhone = $_POST['defendantPhone'];
    $defendantDate = $_POST['defendantDate'];
    $defendantAddress = $_POST['defendantAddress'];
    $defendantDescription = $_POST['defendantDescription'];

    $blotterType = $_POST['blotterType'];
    $caseType = $_POST['case'];
    $incidentTitle = $_POST['incidentTitle'];
    $dateOfIncident = $_POST['dateOfIncident'];
    $timeOfIncident = $_POST['timeOfIncident'];
    $locationOfIncident = $_POST['locationOfIncident'];
    $narrative = $_POST['narrative'];

    // Update the blotter table including the status
    $sql = "UPDATE blotter 
            SET incident_title = '$incidentTitle', 
                incident_date = '$dateOfIncident', 
                incident_time = '$timeOfIncident', 
                location = '$locationOfIncident', 
                description = '$narrative', 
                blotter_type_id = '$blotterType',
                status_id = '$statusID' 
            WHERE blotter_id = '$blotterID'";

    if ($conn->query($sql) === TRUE) {
        // Update complainant details
        if ($complainantType === 'resident' && !empty($complainantID)) {
            $sql_complainant = "UPDATE blotter_parties 
                                SET description = '$complainantDescription' 
                                WHERE role = 'complainant' AND blotter_id = '$blotterID' AND resident_id = '$complainantID'";
            $conn->query($sql_complainant);
        } elseif ($complainantType === 'non-resident') {
            $sql_non_resident = "UPDATE blotter_non_resident 
                                 SET name = '$complainantName', gender_id = '$complainantGender', birthdate = '$complainantDate', 
                                     phone = '$complainantPhone', address = '$complainantAddress', description = '$complainantDescription' 
                                 WHERE non_resident_id IN (
                                    SELECT non_resident_id 
                                    FROM blotter_parties 
                                    WHERE role = 'complainant' AND blotter_id = '$blotterID'
                                 )";
            $conn->query($sql_non_resident);
        }

        // Update defendant details
        if ($defendantType === 'resident') {
            $sql_defendant = "UPDATE blotter_parties 
                              SET description = '$defendantDescription' 
                              WHERE role = 'defendant' AND blotter_id = '$blotterID' AND resident_id = '$defendantID'";
            $conn->query($sql_defendant);
        } elseif ($defendantType === 'non-resident') {
            $sql_non_resident = "UPDATE blotter_non_resident 
                                 SET name = '$defendantName', gender_id = '$defendantGender', birthdate = '$defendantDate', 
                                     phone = '$defendantPhone', address = '$defendantAddress', description = '$defendantDescription' 
                                 WHERE non_resident_id IN (
                                    SELECT non_resident_id 
                                    FROM blotter_parties 
                                    WHERE role = 'defendant' AND blotter_id = '$blotterID'
                                 )";
            $conn->query($sql_non_resident);
        }

        // Update dispute details
        $sql_dispute = "UPDATE blotter_dispute 
                        SET dispute_type = '$caseType', description = '$narrative' 
                        WHERE blotter_id = '$blotterID'";
        $conn->query($sql_dispute);

        
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
    header("Location: ../Dashboard/dashboard.php?id=peace");
}
?>





<form method="POST">
    <div id="peaceContainer">
        <!-- Header Section -->
        <div class="peace">
            <h1>NEW INCIDENT</h1>
            <button id="showResidentList">Show Resident List</button>
        </div>
        
        <hr>

        <!-- Complainant Form -->
        <h3>Complainant</h3>
        <div id="respondentForm">
            <div class="type">
                <label for="complainantType">Complainant Type</label>
                <select id="complainantType" name="complainType">
                    <option value="resident" <?php echo ($complainantID ? 'selected' : ''); ?>>Resident</option>
                    <option value="non-resident" <?php echo (!$complainantID ? 'selected' : ''); ?>>Non-Resident</option>
                </select>
            </div>
            <div class="type">
                <label for="blotterType">Blotter Type</label>
                <select id="blotterType" name="blotterType">
                    <option value="1" <?php echo ($blotterType == 1 ? 'selected' : ''); ?>>Complaint</option>
                    <option value="2" <?php echo ($blotterType == 2 ? 'selected' : ''); ?>>Incident</option>
                </select>
            </div>
        </div>

        <input type="number" id="complainantID" name="complainantID" style="display: none;" value="<?php echo $complainantID; ?>">

        <div class="type">
            <label for="complainantName">Name</label>
            <input type="text" id="complainantName" name="complainantName" oninput="fetchSuggestions(this.value, 'complainant')" value="<?php echo $complainantName; ?>">
            <ul id="complainantSuggestions" class="suggestions"></ul>
        </div>

        <div class="type">
            <label for="complainantGender">Gender</label>
            <select id="complainantGender" name="complainantGender">
                <option value="1" <?php echo ($complainantGender == 1 ? 'selected' : ''); ?>>Male</option>
                <option value="2" <?php echo ($complainantGender == 2 ? 'selected' : ''); ?>>Female</option>
            </select>
        </div>

        <div class="type">
            <label for="complainantPhone">Phone</label>
            <input type="text" id="complainantPhone" name="complainantPhone" value="<?php echo $complainantPhone; ?>">
        </div>

        <div class="type">
            <label for="complainantDate">Birthdate</label>
            <input type="date" id="complainantDate" name="complainantDate" value="<?php echo $complainantDate; ?>">
        </div>

        <div class="type">
            <label for="complainantAddress">Address</label>
            <input type="text" id="complainantAddress" name="complainantAddress" value="<?php echo $complainantAddress; ?>">
        </div>

        <div class="type">
            <label for="description">Description</label>
            <textarea id="description" name="complainantDescription" rows="4"><?php echo $complainantDescription; ?></textarea>
        </div>

        <br><br>
        <hr>

        <!-- Defendant Form -->
        <h3>Defendant</h3>
        <div id="respondentForm">
            <div class="type">
                <label for="defendantType">Offender Type</label>
                <select id="defendantType" name="defendantType">
                    <option value="resident" <?php echo ($defendantID ? 'selected' : ''); ?>>Resident</option>
                    <option value="non-resident" <?php echo (!$defendantID ? 'selected' : ''); ?>>Non-Resident</option>
                </select>
            </div>
        </div>

        <input type="number" id="defendantID" name="defendantID" style="display: none;" value="<?php echo $defendantID; ?>">

        <div class="type">
            <label for="defendantName">Name</label>
            <input type="text" id="defendantName" name="defendantName" oninput="fetchSuggestions(this.value, 'defendant')" value="<?php echo $defendantName; ?>">
            <ul id="defendantSuggestions" class="suggestions"></ul>
        </div>

        <div class="type">
            <label for="defendantGender">Gender</label>
            <select id="defendantGender" name="defendantGender">
                <option value="1" <?php echo ($defendantGender == 1 ? 'selected' : ''); ?>>Male</option>
                <option value="2" <?php echo ($defendantGender == 2 ? 'selected' : ''); ?>>Female</option>
            </select>
        </div>

        <div class="type">
            <label for="defendantPhone">Phone</label>
            <input type="number" id="defendantPhone" name="defendantPhone" value="<?php echo $defendantPhone; ?>">
        </div>

        <div class="type">
            <label for="defendantDate">Birthdate</label>
            <input type="date" id="defendantDate" name="defendantDate" value="<?php echo $defendantDate; ?>">
        </div>

        <div class="type">
            <label for="defendantAddress">Address</label>
            <input type="text" id="defendantAddress" name="defendantAddress" value="<?php echo $defendantAddress; ?>">
        </div>

        <div class="type">
            <label for="defendantDescription">Description</label>
            <textarea id="defendantDescription" name="defendantDescription" rows="4"><?php echo $defendantDescription; ?></textarea>
        </div>
 


        <br><br>
        <hr>

        <!-- Incident Reported Form -->
        <h3>Incident Reported</h3>
        <div id="incidentForm">
            <div class="case">
                <label for="caseType">Case</label>
                <label>
                    <input type="radio" name="case" value="criminal" <?= $caseType === 'criminal' ? 'checked' : '' ?>> Criminal
                </label>
                <label>
                    <input type="radio" name="case" value="civil" <?= $caseType === 'civil' ? 'checked' : '' ?>> Civil
                </label>
                <label>
                    <input type="radio" name="case" value="others" <?= $caseType === 'others' ? 'checked' : '' ?>> Others
                </label>
            </div>


            <div id="respondentForm">
                <div class="type">
                    <label for="incidentTitle">Incident Title</label>
                    <input type="text" id="incidentTitle" name="incidentTitle" value="<?php echo $incidentTitle; ?>">
                </div>

                <div class="type">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="1">Mediated</option>
                        <option value="2">Conciliated</option>
                        <option value="3">Arbitrated (Decision)</option>
                        <option value="4">Arbitrated (Agreement)</option>
                        <option value="5">Dismissed</option>
                        <option value="6">Certified Case (Unresolved)</option>
                    </select>
                </div>

            </div>

            <div id="respondentForm">
                <div class="type">
                    <label for="dateOfIncident">Date of Incident</label>
                    <input type="date" id="dateOfIncident" name="dateOfIncident" value="<?php echo $dateOfIncident; ?>" >
                </div>

                <div class="type">
                    <label for="timeOfIncident">Time of Incident</label>
                    <input type="time" id="timeOfIncident" name="timeOfIncident" value="<?php echo $timeOfIncident; ?>" >
                </div>

            </div>

            <div id="respondentForm">
                <div class="type">
                    <label for="locationOfIncident">Location of Incident</label>
                    <input type="text" id="locationOfIncident" name="locationOfIncident" value="<?php echo $locationOfIncident; ?>" >
                </div>
            </div>
            <div id="respondentForm">
                <div class="type">
                        <label for="narrative">Narrative</label>
                        <textarea id="narrative" name="narrative" rows="4"><?php echo $narrative; ?></textarea>
                    </div>
                </div>
            </div>

             

            

            

           

            
            
            

        <br><br>

        <input type="submit" value="Submit">
    </div>
</form>

<script>
    function fetchSuggestions(query, type) {
        console.log(`${type}Type`);
        const personType = document.getElementById(`${type}Type`).value;

        if(personType ==  "resident") {
            if (!query.trim()) {
                clearSuggestions(type);
                return;
            }

            fetch('../accounts/fetch_resident_details.php?query=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    displaySuggestions(data, type);
                })
                .catch(error => console.error('Error fetching suggestions:', error));
        }

}

function displaySuggestions(data, type) {
    const suggestionsList = document.getElementById(type + 'Suggestions');
    clearSuggestions(type);

    data.forEach(resident => {
        const suggestionItem = document.createElement('li');
        suggestionItem.textContent = resident.fullName;

        // Hover to show tooltip
        suggestionItem.addEventListener('mouseenter', () => showTooltip(resident, suggestionItem));
        suggestionItem.addEventListener('mouseleave', closeTooltip);

        // Click to select
        suggestionItem.addEventListener('click', () => {
            document.getElementById(type + 'ID').value = resident.resident_id;
            document.getElementById(type + 'Name').value = resident.fullName;
            document.getElementById(type + 'Gender').value = resident.gender_ID;
            document.getElementById(type + 'Date').value = resident.birthdate;
            document.getElementById(type + 'Address').value = resident.address;
            closeTooltip();
            suggestionsList.innerHTML = '';
        });

        suggestionsList.appendChild(suggestionItem);
    });
}

function clearSuggestions(type) {
    const suggestionsList = document.getElementById(type + 'Suggestions');
    suggestionsList.innerHTML = '';
}

function showTooltip(resident, suggestionItem) {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.innerHTML = `
    <strong>Address:</strong> ${resident.address}<br>
    <strong>Gender:</strong> ${resident.sex}<br>
    <strong>Birthdate:</strong> ${resident.birthdate}
`;
    tooltip.style.position = 'absolute';
    tooltip.style.left = `${suggestionItem.offsetLeft}px`;
    tooltip.style.top = `${suggestionItem.offsetTop + suggestionItem.offsetHeight}px`;

    suggestionItem.appendChild(tooltip);
}

function closeTooltip() {
    const tooltips = document.querySelectorAll('.tooltip');
    tooltips.forEach(tooltip => tooltip.remove());
}


</script>
    

