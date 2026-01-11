<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Account</title>
    <style>
        /* Background Blur */
        #overlayBlur {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            display: none;
            z-index: 1;
        }

        #modalContainer h2 {
            color: darkBlue; 
            text-shadow: 0px 5px 8px rgba(0, 0, 0, 0.3);
        }

        /* Modal Container */
        #modalContainer {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            max-height: 95vh;
            background: white;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            display: none;
            z-index: 2;
            overflow: hidden;
        }

        /* Modal Content */
        .modalContent {
            position: relative;
            text-align: center;
            padding: 10px;
        }

        /* Scrollable Form Wrapper */
        .scrollableForm {
            max-height: 80vh;
            overflow-y: auto;
            padding: 20px;
        }

        /* Form Layout */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Form Row with Flexbox */
        .formGroup {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Form Field (each input or select) */
        .inputField {
            flex: 1 1 30%;
            min-width: 150px;
            margin-left: 20px;
        }

        /* Form Labels and Inputs */
        form label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        form input, form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Submit Button */
        #submitBtn {
            width: 30%;
            padding: 10px;
            background-color: #2c54f2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        form #submitBtn:hover {
            background-color: #3a65f5;
        }

        /* Close Button */
        .closeButton {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }

        .closeButton:hover {
            color: #2c54f2;
        }

        /* Recommendations List */
        #suggestionsList {
            list-style-type: none;
            padding: 0;
            border: 1px solid #ddd;
            max-height: 500px;
            overflow-y: auto;
            margin-top: 5px;
            display: none;
            width: calc(100% - 40px); /* Adjust to input width */
            background-color: white;
            z-index: 20;
        }

        #suggestionsList li {
            padding: 8px;
            cursor: pointer;
        }

        #suggestionsList li:hover {
            background-color: #f0f0f0;
        }

        /* Tooltip Modal */
        #tooltipModal {
            position: absolute;
            top: 0;
            left: calc(100% + 10px); /* Place beside the form */
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: none;
            max-width: 300px;
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
<div id="overlayBlur" onclick="closeModal()"></div>

<!-- Tooltip Modal for Resident Details -->
<div id="tooltipModal">
    <h3>Resident Details</h3>
    <p id="tooltipContent"></p>
    <button onclick="closeTooltip()">Close</button>
</div>

<!-- Modal Container -->
<div id="modalContainer">
    <div class="modalContent">
        <h2>Add Account</h2>
        <p>Fill up all the required fields with an asterisk*</p>
        <button class="closeButton" onclick="closeModal()">X</button>

        <!-- Scrollable Form Container -->
        <div class="scrollableForm">
            <form method="post">


            <input type="number" id="id" name="id" required style="display: none;">


    
                <!-- First Row -->
                <div class="formGroup">
                    <label for="residentName">Name*</label>
                    <input type="text" id="residentName" name="residentName" placeholder="Search by name..." required>
                </div>

                <div class="formGroup">
                    <div id="suggestionsList"></div>
                </div>

                <div class="formGroup">
                    <label for="username">Username*</label>
                    <input type="text" id="username" name="username" placeholder="username" required>
                </div>

                <div class="formGroup">
                    <label for="password">Password*</label>
                    <input type="text" id="password" name="password" placeholder="password" required>
                </div>
                <div class="formGroup">
                    <label for="phone">Phone*</label>
                    <input type="text" id="phone" name="phone" placeholder="phone" required>
                </div>
                <div class="formGroup">
                    <label for="position">Position*</label>
                    <select name="position" id="position">
                        <option value="1">Barangay Secretary</option>
                        <option value="3">Barangay Treasurer</option>
                        <option value="5">Barangay Captain</option>
                    </select>
                </div>

                



                <input id="submitBtn" type="submit" value="Add">
            </form>
        </div>
    </div>
</div>

<?php
include "insert_user.php";
?>

<script>
    let debounceTimer;

    document.getElementById('residentName').addEventListener('input', function(event) {
        clearTimeout(debounceTimer);

        const query = event.target.value.trim();
        const suggestionsList = document.getElementById('suggestionsList');

        if (query.length > 0) {
            debounceTimer = setTimeout(() => {
                fetchSuggestions(query);
            }, 500);
        } else {
            suggestionsList.style.display = 'none';
            suggestionsList.innerHTML = '';
        }
    });

    function fetchSuggestions(query) {
        const suggestionsList = document.getElementById('suggestionsList');
        const residentName = document.getElementById('residentName');
        const residentID = document.getElementById('id');
        suggestionsList.innerHTML = '<li>Loading...</li>';
        suggestionsList.style.display = 'block';

        fetch(`../accounts/fetch_resident_details.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                suggestionsList.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(resident => {
                        const suggestionItem = document.createElement('li');
                        suggestionItem.textContent = resident.fullName;

                        suggestionItem.addEventListener('mouseenter', function() {
                            showTooltip(resident, suggestionItem);
                        });

                        suggestionItem.addEventListener('click', function() {
                            closeTooltip();
                            suggestionsList.innerHTML = '';
                            residentName.value = resident.fullName;
                            residentID.value = resident.resident_id;
                        });


                        suggestionItem.addEventListener('mouseleave', closeTooltip);

                        suggestionsList.appendChild(suggestionItem);
                    });
                } else {
                    suggestionsList.innerHTML = '<li>No results found.</li>';
                }
            })
            .catch(() => {
                suggestionsList.innerHTML = '<li>Error fetching results.</li>';
            });
    }

    function showTooltip(resident, suggestionItem) {
        const tooltipModal = document.getElementById('tooltipModal');
        const rect = suggestionItem.getBoundingClientRect();

        tooltipModal.style.top = `${rect.top + window.scrollY}px`;
        tooltipModal.style.left = `${rect.right + 10}px`;
        tooltipModal.style.display = 'block';

        document.getElementById('tooltipContent').innerHTML = `
            <p><strong>Name:</strong> ${resident.fullName}</p>
            <p><strong>Address:</strong> ${resident.address}</p>
            <p><strong>Sex:</strong> ${resident.sex}</p>
            <p><strong>Birthdate:</strong> ${resident.birthdate}</p>
        `;
    }

    function closeTooltip() {
        const tooltipModal = document.getElementById('tooltipModal');
        tooltipModal.style.display = 'none';
        document.getElementById('tooltipContent').innerHTML = '';
    }

    function closeModal() {
        document.getElementById('modalContainer').style.display = 'none';
        document.getElementById('overlayBlur').style.display = 'none';
    }
</script>
</body>
</html>
