<?php
        include "process_new_person.php";
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Incident</title>
    <style>
        /* Basic Styles */
        .input-group {
            margin-bottom: 10px;
        }

        /* Suggestions styles */
        .suggestions {
            list-style-type: none;
            padding: 0;
            margin: 0;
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

        #submit {
            background-color: darkBlue;
            margin-left: 50px;
            color: white;
            padding-left: 12px;
            padding-right: 12px;
            padding-bottom: 5px;
            padding-top: 5px;
            border-radius: 5px;
        }

        #submit:hover {
            background-color: blue;
            color: white;
        }
    </style>
</head>
<body>

    <div id="peaceContainer">

    

        <div class="peace">
            <h1>NEW PERSON INVOLVE</h1>
            <!-- Updated to navigate to a new page instead of opening a pop-up -->
            <button id="showResidentListButton" onclick="showResidentList(123)">Show Resident List</button> <!-- Example incidentID 123 -->
        </div>
        
        <hr>

        <form method="POST">
            
            <input type="number" id="residentInput" name="residentInput" style="display: none;">
            <!-- Complainant Information -->
                <div id="respondentForm">
                <div class="type">
                    <label for="complainantTypeSelect">Person Type</label>
                    <select id="incidentTypeSelect" name="incidentTypeSelect">
                        <option value="complainant/added">Complainant</option>
                        <option value="defendant/added">Defendant</option>
                    </select>
                </div>
                <div class="type">
                    <label for="complainantTypeSelect">Complainant Type</label>
                    <select id="complainantTypeSelect" name="complainantTypeSelect">
                        <option value="resident">Resident</option>
                        <option value="non-resident">Non-Resident</option>
                    </select>
                </div>
                
            </div>

            <!-- Complainant Details -->

            <div id="respondentForm">
                <div class="type">
                    <label for="complainantNameInput" >Name</label>
                    <input type="text" id="complainantNameInput" autocomplete="nofill" name="complainantNameInput" oninput="fetchResidentSuggestions(this.value, 'complainant')">
                    <ul id="complainantSuggestionsList" class="suggestions"></ul>
                </div>
                <div class="type">
                    <label for="complainantGenderSelect">Gender</label>
                    <select id="complainantGenderSelect" name="complainantGenderSelect">
                        <option value="">-- Select --</option>
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                    </select>
                </div>
            </div>

            <!-- Complainant Phone & Date -->
            <div id="respondentForm">
                <div class="type">
                    <label for="complainantPhoneInput">Phone</label>
                    <input type="number" id="complainantPhoneInput" name="complainantPhoneInput">
                </div>

                <div class="type">
                    <label for="complainantDateInput">Birthdate</label>
                    <input type="date" id="complainantDateInput" name="complainantDateInput">
                </div>
            </div>

            <!-- Address -->
            <div class="type">
                <label for="complainantAddressInput">Address</label>
                <input type="text" id="complainantAddressInput" name="complainantAddressInput">
            </div>

            <!-- Description -->
            <div class="type">
                <label for="incidentDescriptionInput">Description</label>
                <textarea id="incidentDescriptionInput" name="incidentDescriptionInput" rows="4"></textarea>
            </div>

            <br>
            <br>
            <input type="submit" id="submit">
        </form>
       
    </div>

    <script>
        // Redirect to the new page with incident details
        function showResidentList(incidentID) {
            // You can pass the incidentID in the URL if necessary, or redirect directly to a different page
            window.location.href = 'resident_list_page.php?incidentID=' + incidentID;
        }

        // Fetch Suggestions (for resident name)
        function fetchResidentSuggestions(query, type) {
            const personType = document.getElementById("complainantTypeSelect").value;

            if(personType ==  "resident") {
                if (!query.trim()) {
                    clearSuggestions(type);
                    return;
                }

                fetch('../accounts/fetch_resident_details.php?query=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        displayResidentSuggestions(data, type);
                    })
                    .catch(error => console.error('Error fetching suggestions:', error));
            }
            
        }

        // Display suggestions
        function displayResidentSuggestions(data, type) {
            
            
            const suggestionsList = document.getElementById(type + 'SuggestionsList');
            clearSuggestions(type);

            data.forEach(resident => {
                const suggestionItem = document.createElement('li');
                suggestionItem.textContent = resident.fullName;

                // Hover to show tooltip
                suggestionItem.addEventListener('mouseenter', () => showTooltip(resident, suggestionItem));
                suggestionItem.addEventListener('mouseleave', closeTooltip);

                // Click to select
                suggestionItem.addEventListener('click', () => {
                    document.getElementById('residentInput').value = resident.resident_id;
                    document.getElementById(type + 'NameInput').value = resident.fullName;
                    document.getElementById(type + 'GenderSelect').value = resident.gender_ID;
                    document.getElementById(type + 'DateInput').value = resident.birthdate;
                    document.getElementById(type + 'AddressInput').value = resident.address;
                    document.getElementById(type + 'PhoneInput').value = resident.phone;
                    closeTooltip();
                    suggestionsList.innerHTML = '';
                });

                suggestionsList.appendChild(suggestionItem);
            });
        }

        // Clear suggestions
        function clearSuggestions(type) {
            const suggestionsList = document.getElementById(type + 'SuggestionsList');
            suggestionsList.innerHTML = '';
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
    </script>
    
</body>
</html>
