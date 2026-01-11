<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Resident Form</title>
    <style>
        /* Background Blur */
        #uniqueBackgroundBlur {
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

        #uniquePopupContainer h2 {
            color: darkBlue; 
            text-shadow: 0px 5px 8px rgba(0, 0, 0, 0.3);
        }

        /* Popup Container */
        #uniquePopupContainer {
            position: fixed;
            top: 50%;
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
        .uniquePopupContent {
            position: relative;
            text-align: center;
            padding: 10px;
        }

        /* Scrollable Form Wrapper */
        .uniqueFormWrapper {
            max-height: 60vh;
            overflow-y: auto;
            padding: 20px;
        }

        /* Form Layout */
        .uniqueForm {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Form Row with Flexbox */
        .uniqueFormRow {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Form Field */
        .uniqueFormField {
            flex: 1 1 30%;
            min-width: 150px;
            margin-left: 20px;
        }

        .uniqueForm label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .uniqueForm input, .uniqueForm select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Submit Button */
        #uniqueSubmitButton {
            width: 30%;
            padding: 10px;
            background-color: #2c54f2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Close Button */
        .uniqueCloseBtn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }

        .uniqueCloseBtn:hover {
            color: #2c54f2;
        }
    </style>
</head>
<body>
    <!-- Background Blur -->

    
    <div id="uniqueBackgroundBlur" onclick="closeUniquePopup()"></div>

    <!-- Popup Container -->
    <div id="uniquePopupContainer">
        <div class="uniquePopupContent">
            <h2>Edit Personal Information</h2>
            <p>Fill up all the required fields with an asterisk*</p>
            <button class="uniqueCloseBtn" onclick="closeUniquePopup()">X</button>

            <!-- Scrollable Form Container -->
            <div class="uniqueFormWrapper">
            <form method="post" action="../Resident_Profiling/update_server.php">
                    <input type="text" id="resID" name="resID" placeholder="" style="display: none;">
                    <div class="formRow">

                        <div class="formField">
                            <label>First Name*</label>
                            <input type="text" id="firstName" name="firstName" placeholder="First name" required>
                        </div>
                        <div class="formField">
                            <label>Middle Name</label>
                            <input type="text" id="middleName" name="middleName" placeholder="Middle name">
                        </div>
                        <div class="formField">
                            <label>Last Name*</label>
                            <input type="text" id="lastName" name="lastName" placeholder="Last name" required>
                        </div>
                        <div class="formField">
                            <label>Suffix</label>
                            <select id="suffix" name="suffix">
                                <option value="1">N/A</option>
                                <option value="2">Jr</option>
                                <option value="3">Sr</option>
                            </select>
                        </div>
                    </div>

                    <!-- Second Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Sex*</label>
                            <select id="sex" name="sex" required>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                        </div>
                        <div class="formField">
                            <label>Birthdate*</label>
                            <input type="date" id="date" name="birthdate" required>
                        </div>
                    </div>

                    <!-- Third Row -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Age*</label>
                            <input type="text" id="residentAge" name="age" placeholder="Age" readonly required>
                        </div>
                        <div class="formField">
                            <label>Civil Status*</label>
                            <select id="civilStatus" name="civilStatus" required>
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
                            <select id="citizenship" name="citizenship" required>
                                <option value="Filipino">Filipino</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="formField">
                            <label>Religion*</label>
                            <select id="religion" name="religion" required>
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
                            <select id="occupationID" name="occupation">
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
                            <input type="text" id="typedOccupation" name="otherOccupation" placeholder="occupation" disabled>
                        </div>
                        <div class="formField">
                            <label>Occupation Status</label>
                            <select id="occupationStatus" name="occupationStatus">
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
                            <input type="text" id="phone" name="contact" placeholder="Contact number">
                        </div>
                    </div>

                    

                    <h2>Address</h2>
                    <!-- Address fields -->
                    <div class="formRow">
                        <div class="formField">
                            <label>Unit/Room/Floor</label>
                            <input type="number" id="UnitRoomFloor" name="UnitRoomFloor" placeholder="Unit/Room/Floor">
                        </div>
                        <div class="formField">
                            <label>Building Name</label>
                            <input type="text" id="BuildingName" name="BuildingName" placeholder="Building name">
                        </div>
                        <div class="formField">
                            <label>Lot</label>
                            <input type="number" id="Lot" name="Lot" placeholder="Lot">
                        </div>
                    </div>

                    <div class="formRow">
                        <div class="formField">
                            <label>Block</label>
                            <input type="text"  id="block" name="block" placeholder="Block">
                        </div>
                        <div class="formField">
                            <label>Phase</label>
                            <input type="text" id="phase" name="phase" placeholder="Phase">
                        </div>
                        <div class="formField">
                            <label>House Number</label>
                            <input type="text" id ="houseNumber" name="houseNumber" placeholder="House number">
                        </div>
                    </div>


                    <div class="formRow">
                        <div class="formField">
                            <label>Street*</label>
                            <input type="text" id="Street" name="Street" placeholder="Street" required>
                        </div>
                        <div class="formField">
                            <label>Subdivision</label>
                            <input type="text" id="subdivision" name="subdivision" placeholder="Subdivision">
                        </div>
                        <div class="formField">
                            <label>Purok No.*</label>
                            <select id="PurokNumber" name="PurokNumber">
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
                            <select id="AddressType" name="AddressType" required>
                                <option value="1">Permanent</option>
                                <option value="2">Present</option>
                                <option value="3">Birthplace</option>
                            </select>
                        </div>
                    </div>

                    <div class="formRow">
                        <div class="formField">
                            <label>Status*</label>
                            <select id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <input id="button" type="submit" value="Add Profile">
                </form>

               

    <script>

        const occupation = document.getElementById('occupationID');
        const otherOccupation = document.getElementById('typedOccupation');

        // Function to toggle the `otherOccupation` input field
        function toggleOtherOccupation() {
            if (occupation.value === 'other') {
                // Enable the input field if "Other" is selected
                otherOccupation.disabled = false;
            } else {
                // Disable the input field if any other option is selected
                otherOccupation.disabled = true;
            }
        }

        // Initial check on page load
        toggleOtherOccupation();

        // Add an event listener to handle changes
        occupation.addEventListener('change', toggleOtherOccupation);



           function openUniquePopup(id) {

            residentId = id;
            console.log(residentId);

    // Show the popup and background blurs
    document.getElementById("uniquePopupContainer").style.display = "block";
    document.getElementById("uniqueBackgroundBlur").style.display = "block";

    // Fetch the resident data when the popup opens
   // Get the resident ID from the query string
    fetch('../Resident_Profiling/resident_update.php?resident_id=' + residentId)
        .then(response => response.json())
        .then(data => {
            if (data) {

                $age = calculateAge(data.birthday);
            
                document.getElementById('firstName').value = data.first_name;
                document.getElementById('resID').value = data.resident_id;
                document.getElementById("phone").value = String(data.phone);
                document.getElementById("status").value = data.resident_status;
                console.log(data.resident_status);
                document.getElementById("typedOccupation").value = data.occupation;
                document.getElementById("occupationID").value = data.occupation_id == null ? 'other' : data.occupation_id;
                document.getElementById('middleName').value = data.middle_name || '';
                document.getElementById("lastName").value = data.last_name;
                document.getElementById("suffix").value = data.suffix; // select
                document.getElementById("religion").value = data.religion; // select
                document.getElementById("sex").value = data.sex === 'Male' ? '1' : '2'; // select
                document.getElementById("date").value = data.birthday; //date
                document.getElementById("residentAge").value = $age;
                document.getElementById("civilStatus").value = data.status === 'Single' ? '1' : 
                                                                        data.status === 'Married' ? '2' : 
                                                                        data.status === 'Widow/er' ? '3' : '4';// select
                
                // Prefill address fields
                document.getElementById("UnitRoomFloor").value = data.address.unit_room_floor !== null ? data.address.unit_room_floor : '';
                document.getElementById("BuildingName").value = data.address.building_name !== null ? data.address.building_name : '';
                document.getElementById("Lot").value = data.address.lot_number !== null ? data.address.lot_number : '';
                document.getElementById("block").value = data.address.block_number !== null ? data.address.block_number : '';
                document.getElementById("phase").value = data.address.phase_number !== null ? data.address.phase_number : '';
                document.getElementById("houseNumber").value = data.address.house_number !== null ? data.address.house_number : '';
                document.getElementById("Street").value = data.address.street_name !== null ? data.address.street_name : '';
                document.getElementById("subdivision").value = data.address.subdivision !== null ? data.address.subdivision : '';
                document.getElementById("PurokNumber").value = data.address.purok !== null ? data.address.purok : ''; // select
                document.getElementById("AddressType").value = data.address.address_type !== null ? data.address.address_type : '';
 // select
                
              

            } else {
                alert('Error: Resident data not found.');
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            
           
        });
}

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



                </script>
        </div>
    </div>
</div>


