<?php
include "../alert/alert.php";
if (isset($_GET["alert"]) && $_GET["alert"] == "doc") {
    echo "<script>showPopup('Request Inserted', 'Document has been inserted.');</script>";
    unset($_GET["alert"]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permit | Clearance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        #peaceContainer {
            width: 60%;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        hr {
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .input-group input, 
        .input-group select {
            width: 60%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #f5f5f5;
        }

        .input-group select {
            cursor: pointer;
        }

        .input-grou {
            margin-bottom: 15px;
        }

        .input-grou label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .input-grou input, 
        .input-grou select {
            width: 60%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #f5f5f5;
        }

        .input-grou select {
            cursor: pointer;
        }


        .hidden {
            display: none;
        }

        .suggestions {
            list-style-type: none;
            padding: 0;
            margin: 0;
            width: 50%;
            max-height: 150px;
            overflow-y: auto;
        }

        .suggestions li {
            padding: 5px;
            cursor: pointer;
        }

        .suggestions li:hover {
            background-color: #f0f0f0;
        }

        


    </style>
    <script>
        function toggleFields() {
            const fields = {
                "1": ["name", "civil_status", "address", "day", "purpose", "month", "year"], // Barangay Clearance
                "2": ["name", "civil_status", "address", "day", "month", "year"], // Residency Certificate
                "3": ["trade_name", "name", "address", "business_type", "valid_till", "day", "month", "year"], // Business Permit
                "4": ["name", "civil_status", "parent_age", "address", "child_con", "child_name", "child_age", "official_name", "issue_date", "day", "month", "year"], // Affidavit of Solo Parent
                "5": ["name", "civil_status", "address", "day", "month", "year"], // Solo Parent
                "6": ["name", "civil_status", "address", "name_var2", "day", "month", "year"], // Same Person
                "7": ["name", "civil_status", "address", "business_type", "word_income", "number", "purpose", "day", "month", "year"] // Income Certificate
            };

            const selected = document.getElementById("clearanceSelect").value;
            const allFields = document.querySelectorAll(".input-group");
            
            // Hide all fields first
            allFields.forEach(field => field.classList.add("hidden"));

            // Show fields relevant to the selected document
            if (selected in fields) {
                fields[selected].forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    if (field) {
                        field.classList.remove("hidden");
                    }
                });
            }
        }

        function setValidTill() {
    const validTillInput = document.getElementById("validTillInput");
    if (validTillInput) {
        const today = new Date();
        const nextYear = new Date(today);
        nextYear.setFullYear(today.getFullYear() + 1);

        // Format the date as YYYY-MM-DD
        const year = nextYear.getFullYear();
        const month = String(nextYear.getMonth() + 1).padStart(2, '0');
        const day = String(nextYear.getDate()).padStart(2, '0');
        validTillInput.value = `${year}-${month}-${day}`;

        console.log(`Valid Till set to: ${validTillInput.value}`);
    } else {
        console.warn("Field with ID 'validTillInput' not found!");
    }
}






document.addEventListener("DOMContentLoaded", () => {
        setValidTill();
        setCurrentDate();
    });

// Fetch Suggestions (for resident name)
function fetchResidentSuggestions(query, type, id, ageInput) {
    if (!query.trim()) {
        clearSuggestions(type, id);
        return;
    }

    fetch('../accounts/fetch_resident_details.php?query=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            displayResidentSuggestions(data, type, id, ageInput);
        })
        .catch(error => console.error('Error fetching suggestions:', error));
}

// Display suggestions
function displayResidentSuggestions(data, type, id, ageInput) {
    const suggestionsList = document.getElementById(id + type + 'SuggestionsList');
    clearSuggestions(type, id);

    data.forEach(resident => {
        const suggestionItem = document.createElement('li');
        suggestionItem.textContent = resident.fullName;

        // Hover to show tooltip
        suggestionItem.addEventListener('mouseenter', () => showTooltip(resident, suggestionItem));
        suggestionItem.addEventListener('mouseleave', closeTooltip);

        // Click to select
        suggestionItem.addEventListener('click', () => {
            document.getElementById('residentInput').value = resident.resident_id;
            document.getElementById(id).value = resident.first_name + " " + resident.last_name;
            document.getElementById("civilStatusInput").value = resident.marital_id;
            document.getElementById("addressInput").value = id != "childNameInput" ? resident.address : document.getElementById("addressInput").value;
            document.getElementById("genderID").value = resident.gender_ID;
            console.log(resident.fullName);

            setResidentAge(resident, ageInput);
            //document.getElementById(type + 'GenderSelect').value = resident.gender_ID;
            //document.getElementById(type + 'DateInput').value = resident.birthdate;
            //document.getElementById(type + 'AddressInput').value = resident.address;
            //document.getElementById(type + 'PhoneInput').value = resident.phone;
            closeTooltip();
            suggestionsList.innerHTML = '';
        });

        suggestionsList.appendChild(suggestionItem);
    });
}

// Clear suggestions
function clearSuggestions(type, id) {
    const suggestionsList = document.getElementById(id + type + 'SuggestionsList');
    suggestionsList.innerHTML = '';
}

function calculateAge(birthdate) {
    const birthDateObj = new Date(birthdate);
    const today = new Date();
    let age = today.getFullYear() - birthDateObj.getFullYear();
    const monthDifference = today.getMonth() - birthDateObj.getMonth();

    // Adjust age if the birthdate hasn't occurred yet this year
    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDateObj.getDate())) {
        age--;
    }

    return age;
}

// Function to set the calculated age in the parentAgeInput field
function setResidentAge(resident, id) {
    const parentAgeInput = document.getElementById(id);
    if (parentAgeInput && resident.birthdate) {
        const age = calculateAge(resident.birthdate);
        parentAgeInput.value = age;
        console.log('Calculated Age:', age); // Logs the calculated age
    } else {
        console.warn("Resident's birthdate or parentAgeInput field is missing!");
    }
}

// Show tooltip on hover
function showTooltip(resident, suggestionItem) {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.innerHTML = ` 
        <strong>Address:</strong> ${resident.address}<br>
        <strong>Gender:</strong> ${resident.sex}<br>
        <strong>Birthdate:</strong> ${resident.birthdate}
    `;
    tooltip.style.position = 'absolute';
    tooltip.style.left = `${suggestionItem.offsetLeft + suggestionItem.offsetWidth}px`;
    tooltip.style.top = `${suggestionItem.offsetTop}px`;

    suggestionItem.appendChild(tooltip);
}

// Close tooltip
function closeTooltip() {
    const tooltip = document.querySelector('.tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

function setCurrentDate() {
    const today = new Date();
    const day = today.getDate();
    const month = today.toLocaleString('default', { month: 'long' });  // Full month name
    const year = today.getFullYear();

    // Determine the suffix for the day (st, nd, rd, th)
    let suffix = 'th';
    if (day === 1 || day === 21 || day === 31) {
        suffix = 'st';
    } else if (day === 2 || day === 22) {
        suffix = 'nd';
    } else if (day === 3 || day === 23) {
        suffix = 'rd';
    }

    // Set values to inputs
    document.getElementById('dayInput').value = day + suffix;
    document.getElementById('monthInput').value = month;
    document.getElementById('yearInput').value = year;
}

// Call the function to set the current date

function addChildInput() {
        const container = document.getElementById('children-container');
        const template = document.getElementById('child-template');
        const newChild = template.cloneNode(true);
        newChild.id = ''; // Clear the ID to avoid duplication
        newChild.style.display = 'block'; // Make it visible
        container.appendChild(newChild);
    }

    function handleChildInput(input) {
        const container = document.getElementById('children-container');
        const inputs = container.querySelectorAll('.child-name-input');
        const lastInput = inputs[inputs.length - 1];
        
        // Check if the current input is the last one and is not empty
        if (input === lastInput && input.value.trim() !== '') {
            addChildInput();
        }
    }

    




    </script>
</head>
<body>


<div id="peaceContainer">
    <h1>PERMIT | CLEARANCE</h1>
    <button id="view-documents" onclick="location.href='../Dashboard/dashboard.php?id=document_status'">View Requests</button>
<button id="view-released-documents" onclick="location.href='../Dashboard/dashboard.php?id=released'">View Released Documents</button>

    <hr>

    <form method="POST" id="documentReq"  action="../ClearanceAndForm/print_doc.php">
        <div class="input-grou">
            <label for="clearanceSelect">Select Clearance/Forms</label>
            <select id="clearanceSelect" name="clearanceSelect" onchange="toggleFields()" required>
                <option value="" disabled selected>-- Select Clearance --</option>
                <option value="1">Barangay Clearance</option>
                <option value="2">Residency Certificate</option>
                <option value="3">Business Permit</option>
                <option value="4">Affidavit of Solo Parent</option>
                <option value="5">Solo Parent</option>
                <option value="6">Same Person</option>
                <option value="7">Income Certificate</option>
            </select>
        </div>


        <div class="input-grou" id="name">
            <label for="nameInput" >Name</label>
            <input type="text" id="inputName" name="name" autocomplete="nofill" oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputName', 'parentAgeInput')">
            <ul id="inputNamecomplainantSuggestionsList" class="suggestions"></ul>
        </div>


        <div class="input-group hidden" id="civil_status">
            <label>Civil Status*</label>
                <select name="civilStatus" id="civilStatusInput" required>
                        <option value="1">Single</option>
                        <option value="2">Married</option>
                        <option value="3">Widow/er</option>
                        <option value="4">Legally Separated</option>
                        <option value="5">Annulled</option>
                </select>
        </div>

        <input type="number" id="genderID" name="genderID" style="display: none;">
        <input type="number" id="residentInput" name="residentInput" style="display: none;">
        <div class="input-group hidden" id="address">
            <label for="addressInput">Address</label>
            <input type="text" id="addressInput" name="address">
        </div>

        <!-- Dynamic Fields -->
        <div class="input-group hidden" id="business_type">
            <label for="businessTypeInput">Business Type</label>
            <input type="text" id="businessTypeInput" name="business_type">
        </div>

        <div class="input-group hidden" id="word_income">
            <label for="wordIncomeInput">Word Income</label>
            <input type="text" id="wordIncomeInput" name="word_income">
        </div>

        <div class="input-group hidden" id="number">
            <label for="numberIncomeInput">Number Income</label>
            <input type="text" id="numberIncomeInput" name="number">
        </div>

        <div class="input-group hidden" id="purpose">
            <label for="purposeInput">Purpose</label>
            <input type="text" id="purposeInput" name="purpose">
        </div>

        <div class="input-group hidden" id="trade_name">
            <label for="tradeNameInput">Trade Name</label>
            <input type="text" id="tradeNameInput" name="trade_name">
        </div>

        <div class="input-group hidden" id="owner">
            <label for="ownerInput">Owner</label>
            <input type="text" id="ownerInput" name="owner">
        </div>

     

        <div class="input-group hidden" id="name_var2">
            <label for="nameVar2Input">Name Variation 2</label>
            <input type="text" id="nameVar2Input" name="name_var2">
        </div>

        <div class="input-group hidden" id="parent_name">
            <label for="parentNameInput">Parent Name</label>
            <input type="text" id="parentNameInput" name="parent_name">
        </div>

        <div class="input-group hidden" id="parent_age">
            <label for="parentAgeInput">Parent Age</label>
            <input type="number" id="parentAgeInput" name="parent_age">
        </div>

        <div id="children-container">
            <div class="input-group" id="child-template" style="display: none;">
                <div class="child-input">
                    <label for="childNameInput">Child Name</label>
                    <input type="text" class="child-name-input" name="child_name[]" oninput="handleChildInput(this)">
                    <ul class="suggestions"></ul>
                </div>
                <div class="child-input">
                    <label for="childAgeInput">Child Age</label>
                    <input type="number" class="child-age-input" name="child_age[]">
                </div>
            </div>
        </div>


        <div class="input-group hidden" id="child_con">
            <button type="button" onclick="addChildInput()">Add Child</button>
        </div>

        <div class="input-group hidden" id="id">
            <label for="idInput">ID</label>
            <input type="text" id="idInput" name="id">
        </div>

        <div class="input-group hidden" id="official_name">
            <label for="officialNameInput">Official Name</label>
            <input type="text" id="officialNameInput" name="official_name" value="<?php echo $fname. " ". $lname; ?>">
        </div>

        <div class="input-group hidden" id="issue_date">
            <label for="issueDateInput">Issue Date</label>
            <input type="date" id="issueDateInput" name="issue_date" value="<?php echo date('Y-m-d'); ?>">
        </div>


      <div class="input-group hidden" id="valid_till">
    <label for="validTillInput">Valid Till</label>
    <input type="date" id="validTillInput" name="valid_till">
</div>


        <!-- Shared Date Fields -->
        <div class="input-group hidden" id="day">
            <label for="dayInput">Day</label>
            <input type="text" id="dayInput" name="day">
        </div>

        <div class="input-group hidden" id="month">
            <label for="monthInput">Month</label>
            <input type="text" id="monthInput" name="month">
        </div>

        <div class="input-group hidden" id="year">
            <label for="yearInput">Year</label>
            <input type="number" id="yearInput" name="year">
        </div>

 



        <button type="submit" id="submit" >Request</button>
    </form>
</div>
</body>
</html>




