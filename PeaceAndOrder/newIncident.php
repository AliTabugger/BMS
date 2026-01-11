<?php
// Include your database connection file
include '../database/db.php';

// Start the session to use session variables
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complainantID'])) {
    // Retrieve posted data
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

    $officialID = $_SESSION['official_id'];

    $blotter_stat = 7;

    $sql = "INSERT INTO blotter (incident_title, incident_date, incident_time, location, description, blotter_type_id, status_id, reporting_person_id) 
            VALUES ('$incidentTitle', '$dateOfIncident', '$timeOfIncident', '$locationOfIncident', '$narrative', '$blotterType', $blotter_stat, '$officialID')";

    if ($conn->query($sql) === TRUE) {
        $blotter_id = $conn->insert_id;

        // Handle complainant
        if ($complainantType === 'resident' && !empty($complainantID)) {
            $sql_complainant = "INSERT INTO blotter_parties (role, blotter_id, resident_id, description) 
                                VALUES ('complainant', '$blotter_id', '$complainantID', '$complainantDescription')";
            $conn->query($sql_complainant);

            $updatePhone = "UPDATE resident SET phone = $complainantPhone WHERE resident_id = $complainantID";

            $conn->query($updatePhone);
        } elseif ($complainantType === 'non-resident') {
            // Insert non-resident details into blotter_non_resident
            $sql_non_resident = "INSERT INTO blotter_non_resident (name, gender_id, birthdate, phone, address, description) 
                                 VALUES ('$complainantName', '$complainantGender', '$complainantDate', '$complainantPhone', '$complainantAddress', '$complainantDescription')";
            if ($conn->query($sql_non_resident) === TRUE) {
                $non_resident_id = $conn->insert_id;
                $sql_complainant = "INSERT INTO blotter_parties (role, blotter_id, non_resident_id, description) 
                                    VALUES ('complainant', '$blotter_id', '$non_resident_id', '$complainantDescription')";
                $conn->query($sql_complainant);
            }
        }

        // Handle defendant
        if ($defendantType === 'resident' ) {
            $sql_defendant = "INSERT INTO blotter_parties (role, blotter_id, resident_id, description) 
                              VALUES ('defendant', '$blotter_id', '$defendantID', '$defendantDescription')";
            $conn->query($sql_defendant);

            $updatePhone = "UPDATE resident SET phone = $defendantPhone WHERE resident_id = $defendantID";

            $conn->query($updatePhone);
        } elseif ($defendantType === 'non-resident') {
            // Insert non-resident details into blotter_non_resident
            $sql_non_resident = "INSERT INTO blotter_non_resident (name, gender_id, birthdate, phone, address, description) 
                                 VALUES ('$defendantName', '$defendantGender', '$defendantDate', '$defendantPhone', '$defendantAddress', '$defendantDescription')";
            if ($conn->query($sql_non_resident) === TRUE) {
                $non_resident_id = $conn->insert_id;
                $sql_defendant = "INSERT INTO blotter_parties (role, blotter_id, non_resident_id, description) 
                                  VALUES ('defendant', '$blotter_id', '$non_resident_id', '$defendantDescription')";
                $conn->query($sql_defendant);
            }
        }

        // Insert dispute details into blotter_dispute
        $sql_dispute = "INSERT INTO blotter_dispute (blotter_id, dispute_type, description) 
                        VALUES ('$blotter_id', '$caseType', '$narrative')";
        $conn->query($sql_dispute);

        echo "Incident recorded successfully!";
        header("Location: ../Dashboard/dashboard.php?id=peace");
        ob_end_flush();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>





<form method="POST">
    <div id="peaceContainer">
        <button id="add-resident" type="button" onclick="goBack()"><i class="fa-solid fa-arrow-left"></i>  Back</button>
        <div class="peace">
            <h1>NEW INCIDENT</h1>
        </div>
        
        <hr>

        <!-- Complainant Form -->
        <h3>Complainant</h3>
        <div id="respondentForm">
            <div class="type">
                <label for="complainantType">Complainant Type</label>
                <select id="complainantType" name="complainType">
                    <option value="resident">Resident</option>
                    <option value="non-resident">Non-Resident</option>
                </select>
            </div>
            <div class="type">
                <label for="blotterType">Blotter Type</label>
                <select id="blotterType" name="blotterType">
                    <option value="1">Complaint</option>
                    <option value="2">Incident</option>
                </select>
            </div>
        </div>


        <input type="number" id="complainantID" name="complainantID" style="display: none;">
        <div id="respondentForm">
            <div class="type">
                <label for="name">Name</label>
                <input type="text" id="complainantName" name="complainantName" autocomplete="nofill" oninput="fetchSuggestions(this.value, 'complainant')">
                <ul id="complainantSuggestions" class="suggestions"></ul>
            </div>

            <div class="type">
                <label for="gender">Gender</label>
                <select id="complainantGender" name="complainantGender">
                    <option value="">-- Select --</option>
                    <option value="1">Male</option>
                    <option value="2">Female</option>
                </select>
            </div>
        </div>

        <div id="respondentForm">
            <div class="type">
                <label for="name">Phone</label>
                <input type="text" id="complainantPhone" name="complainantPhone">
            </div>

            <div class="type">
                <label for="name">Birthdate</label>
                <input type="date" id="complainantDate" name="complainantDate">
            </div>
        </div>

        <div class="type">
            <label for="address">Address</label>
            <input type="text" id="complainantAddress" name="complainantAddress">
        </div>
        <br><br>

        <div class="type">
            <label for="description">Description</label>
            <textarea id="description" name="complainantDescription" rows="4"></textarea>
        </div>

        <br><br>
        <hr>

        <!-- Defendant Form -->
        <h3>Defendant</h3>
        <div id="respondentForm">
            <div class="type">
                <label for="defendantType">Offender Type</label>
                <select id="defendantType" name="defendantType">
                    <option value="resident">Resident</option>
                    <option value="non-resident">Non-Resident</option>
                </select>
            </div>
        </div>


        <input type="number" id="defendantID" name="defendantID" style="display: none;">
        <div id="respondentForm">
            <div class="type">
                <label for="defendantName">Name</label>
                <input type="text" id="defendantName" name="defendantName" autocomplete="nofill" oninput="fetchSuggestions(this.value, 'defendant')">
                <ul id="defendantSuggestions" class="suggestions"></ul>
            </div>

            <div class="type">
                <label for="defendantGender">Gender</label>
                <select id="defendantGender" name="defendantGender">
                    <option value="">-- Select --</option>
                    <option value="1">Male</option>
                    <option value="2">Female</option>
                </select>
            </div>
        </div>

        <div id="respondentForm">
            <div class="type">
                <label for="name">Phone</label>
                <input type="number" id="defendantPhone" name="defendantPhone">
            </div>

            <div class="type">
                <label for="name">Birthdate</label>
                <input type="date" id="defendantDate" name="defendantDate">
            </div>
        </div>

        <div class="type">
            <label for="defendantAddress">Address</label>
            <input type="text" id="defendantAddress" name="defendantAddress">
        </div>
        <br><br>

        <div class="type">
            <label for="defendantDescription">Description</label>
            <textarea id="defendantDescription" name="defendantDescription" rows="4"></textarea>
        </div>

        <br><br>
        <hr>

        <!-- Incident Reported Form -->
        <h3>Incident Reported</h3>
        <div id="incidentForm">
        <h4 for="caseType">Case</h4>
            <div class="case">
                <label><input type="radio" name="case" value="criminal"> Criminal</label>
                <label><input type="radio" name="case" value="civil"> Civil</label>
                <label><input type="radio" name="case" value="others"> Others</label>
            </div>
            <hr>
            <div class="type">
                <label for="incidentTitle">Incident Title</label>
                <input type="text" id="incidentTitle" name="incidentTitle">
            </div>

            <div class="type">
                <label for="dateOfIncident">Date of Incident</label>
                <input type="date" id="dateOfIncident" name="dateOfIncident">
                <label for="timeOfIncident">Time of Incident</label>
                <input type="time" id="timeOfIncident" name="timeOfIncident">
            </div>

           

            <div class="type">
                <label for="locationOfIncident">Location of Incident</label>
                <input type="text" id="locationOfIncident" name="locationOfIncident">
            </div>
            
            <div class="type">
                <label for="narrative">Narrative</label>
                <textarea id="narrative" name="narrative" rows="4"></textarea>
            </div>
        </div>

        <br><br>

        <input type="submit" id="submit" value="Submit">
    </div>
</form>


<script>
    function goBack() {
    window.history.back();
}

    function fetchSuggestions(query, type) {

        const personType = document.getElementById(type + "Type").value;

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
            document.getElementById(type + 'Phone').value = resident.phone;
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

function validateComplainantAndDefendant() {
    const complainantType = document.getElementById("complainantType").value;
    const defendantType = document.getElementById("defendantType").value;

    // Check if both are non-residents
    if (complainantType === "non-resident" && defendantType === "non-resident") {
        alert("Both complainant and defendant cannot be non-residents.");
        
        // Reset one of the dropdowns (e.g., complainantType)
        document.getElementById("complainantType").value = "resident";
    }
}

// Attach event listeners to both dropdowns
document.getElementById("complainantType").addEventListener("change", validateComplainantAndDefendant);
document.getElementById("defendantType").addEventListener("change", validateComplainantAndDefendant);


</script>
    

