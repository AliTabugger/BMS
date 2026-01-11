<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Registration Form</title>
    <style>
        /* Background Blur */
#backgroundBlur {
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

#popupContainer h2 {
    color: darkBlue; 
    text-shadow: 0px 5px 8px rgba(0, 0, 0, 0.3);
}

/* Popup Container */
#popupContainer {
    position: fixed;
    top: 55%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 600px;
    max-height: 80vh;
    background: white;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
    border-radius: 8px;
    display: none;
    z-index: 2;
    overflow: hidden;
}

/* Popup Content */
.popupContent {
    position: relative;
    text-align: center;
    padding: 10px;
}

/* Scrollable Form Wrapper */
.formWrapper {
    max-height: 60vh;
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
.formRow {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

/* Form Field (each input or select) */
.formField {
    flex: 1 1 30%; /* Makes each field take up 45% of the row */
    min-width: 150px;
     /* Ensures fields don’t shrink too much */
     margin-left: 20px
}

/* Form Fields */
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
#button[type="submit"] {
    width: 30%;
    padding: 10px;
    background-color: #2c54f2;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 10px;
}

form button[type="submit"]:hover {
    background-color: #3a65f5;
}

/* Close Button */
.closeBtn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #333;
}

.closeBtn:hover {
    color: #2c54f2;
}


    </style>
</head>
<body>
    <!-- Background Blur -->
    <div id="backgroundBlur" onclick="closeAddPopup()"></div>

    <!-- Popup Container -->
    <div id="popupContainer">
        <div class="popupContent">
            <h2>Personal Information</h2>
            <p>Fill up all the required fields with an asterisk*</p>
            <button class="closeBtn" onclick="closeAddPopup()">X</button>

            <!-- Scrollable Form Container -->
            <div class="formWrapper">
                <form method="post" id="addForm">
                    <!-- First Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>First Name*</label>
                            <input type="text" name="firstName" placeholder="First name" required>
                        </div>
                        <div class="formField">
                            <label>Middle Name</label>
                            <input type="text" name="middleName" placeholder="Middle name">
                        </div>
                        <div class="formField">
                            <label>Last Name*</label>
                            <input type="text" name="lastName" placeholder="Last name" required>
                        </div>
                        <div class="formField">
                            <label>Suffix</label>
                            <select name="suffix">
                                <option value="1">N/A</option>
                                <option value="2">Jr</option>
                                <option value="3">Sr</option>
                                <option value="4">II</option>
                                <option value="5">III</option>
                            </select>
                        </div>
                    </div>

                    <!-- Second Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Sex*</label>
                            <select name="sex" required>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                        </div>
                        <div class="formField">
                            <label>Birthdate*</label>
                            <input type="date" name="birthdate" id="birthdate" required>
                        </div>
                    </div>

                    <!-- Third Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Age*</label>
                            <input type="number" id="age" name="age" placeholder="Age" readonly required>
                        </div>
                        <div class="formField">
                            <label>Civil Status*</label>
                            <select name="civilStatus" required>
                                <option value="1">Single</option>
                                <option value="2">Married</option>
                                <option value="3">Widow/er</option>
                                <option value="4">Legally Separated</option>
                                <option value="5">Annulled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Fourth Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Citizenship*</label>
                            <select name="citizenship" required>
                                <option value="Filipino">Filipino</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="formField">
                            <label>Religion*</label>
                            <select name="religion" required>
                                <option value="1">Ang Dating Daan</option>
                                <option value="2">Baptist</option>
                                <option value="3">Born Again</option>
                                <option value="4">Buddhism</option>
                                <option value="5">Roman Catholic</option>
                                <option value="6">Christian Protestant</option>
                                <option value="7">Iglesia Ni Kristo</option>
                                <option value="8">Islam</option>
                                <option value="9">Jehovah Witness</option>
                                <option value="10">Seventh Day Adventist</option>
                                <option value="11">Other</option>
                                <!-- Include other religion options here as per your list -->
                            </select>
                        </div>
                    </div>

                    <!-- Fifth Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Occupation</label>
                            <select name="occupation" id="occupation">
                                <option value="14">Barangay Official</option>
                                <option value="12">Doctor</option>
                                <option value="4">Driver</option>
                                <option value="10">Factory Worker</option>
                                <option value="3">HouseKeeper</option>
                                <option value="6">Laborer</option>
                                <option value="11">Nurse</option>
                                <option value="9">OFW</option>
                                <option value="7">Pastor</option>
                                <option value="8">Retiree</option>
                                <option value="1">Student</option>
                                <option value="2">Teacher</option>
                                <option value="13">Technician</option>
                                <option value="5">Vendor</option>
                                <option value="other">Other</option>
                                <!-- Include other occupation options here as per your list -->
                            </select>
                        </div>
                        <div class="formField">
                            <label>Other Occupation</label>
                            <input type="text" id="otherOccupation" name="otherOccupation" placeholder="occupation" disabled>
                        </div>
                        <div class="formField">
                            <label>Occupation Status</label>
                            <select name="occupationStatus">
                                <option value="1">Employed</option>
                                <option value="2">Employed Private</option>
                                <option value="3">Employed Government</option>
                                <option value="4">Overseas Filipino Worker (OFW)</option>
                                <option value="5">Self-Employed (SE)</option>
                                <option value="6">Unemployed</option>
                                <!-- Include other occupation status options here as per your list -->
                            </select>
                        </div>
                        <div class="formField">
                            <label>Contact</label>
                            <input type="tel" id="contact" maxlength="11" name="contact" placeholder="Contact number">
                        </div>
                    </div>

                    <h2>Address</h2>
                    <!-- Address fields -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Unit/Room/Floor</label>
                            <input type="number" name="UnitRoomFloor" placeholder="Unit/Room/Floor">
                        </div>
                        <div class="formField">
                            <label>Building Name</label>
                            <input type="text" name="BuildingName" placeholder="Building name">
                        </div>
                        <div class="formField">
                            <label>Lot</label>
                            <input type="number" name="Lot" placeholder="Lot">
                        </div>
                    </div>

                    <div class="formRow">
                        <div class="formField">
                            <label>Block</label>
                            <input type="text" name="block" placeholder="Block">
                        </div>
                        <div class="formField">
                            <label>Phase</label>
                            <input type="text" name="phase" placeholder="Phase">
                        </div>
                        <div class="formField">
                            <label>House Number</label>
                            <input type="text" name="houseNumber" placeholder="House number" required>
                        </div>
                    </div>


                    <div class="formRow">
                        <div class="formField">
                            <label>Street</label>
                            <input type="text" name="Street" placeholder="Street" >
                        </div>
                        <div class="formField">
                            <label>Subdivision</label>
                            <input type="text" name="subdivision" placeholder="Subdivision">
                        </div>
                        <div class="formField">
                            <label>Purok No.*</label>
                            <select name="PurokNumber">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <!-- Include other occupation status options here as per your list -->
                            </select>
                        </div>
                        <div class="formField">
                            <label>Address Type*</label>
                            <select name="AddressType" required>
                                <option value="1">Permanent</option>
                                <option value="2">Present</option>
                                <option value="3">Birthplace</option>
                            </select>
                        </div>
                    </div>

                    <input id="button" type="submit" value="Add Profile">
                </form>
            </div>
        </div>
    </div>

    <?php
    include "insert_resident.php";
    ?>

    <script>
        // Get the select and input elements
        const occupationSelect = document.getElementById('occupation');
const otherOccupationInput = document.getElementById('otherOccupation');
const birthdate = document.getElementById('birthdate');
const age = document.getElementById('age');

// Add an event listener to the select element
occupationSelect.addEventListener('change', function() {
    if (occupationSelect.value === 'other') {
        // Enable the input field if "Other" is selected
        otherOccupationInput.disabled = false;
    } else {
        // Disable the input field if any other option is selected
        otherOccupationInput.disabled = true;
    }
});

birthdate.addEventListener('change', function() {
    age.value = calculateAge(birthdate.value);
});

// Function to calculate age
function calculateAge(birthday) {
    const birthDate = new Date(birthday); // Convert the string to a Date object
    const currentDate = new Date(); // Get the current date
    let age = currentDate.getFullYear() - birthDate.getFullYear(); // Calculate the difference in years

    // Adjust the age if the birthdate hasn't occurred yet this year
    const monthDifference = currentDate.getMonth() - birthDate.getMonth();
    const dayDifference = currentDate.getDate() - birthDate.getDate();
    if (monthDifference < 0 || (monthDifference === 0 && dayDifference < 0)) {
        age--;
    }

    return age;
}

function resetForm() {
    document.getElementById('addForm').reset();

  }

    </script>
</body>
</html>

</body>
</html>

