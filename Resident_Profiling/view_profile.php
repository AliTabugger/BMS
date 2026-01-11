<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Details</title>
    <style>
        /* Background Blur */
        #overlayBlur {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
            display: none;
            z-index: 1;
        }

        /* Popup Container */
        #modalContainer {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            background: #fff;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            display: none;
            z-index: 2;
            overflow: hidden;
        }

        /* Popup Content */
        .modalContent {
            position: relative;
            padding: 20px;
            text-align: center;
            font-family: 'Arial', sans-serif;
        }

        /* Scrollable Content Wrapper */
        .scrollContent {
            max-height: 60vh;
            overflow-y: auto;
            padding: 20px;
            text-align: left;
            border-top: 1px solid #ddd;
            margin-top: 10px;
        }

        /* Close Button */
        .btnClose {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #555;
        }
        .btnClose:hover {
            color: #e74c3c;
        }

        /* Header Styling */
        #modalContainer h2 {
            color: #34495e;
            font-size: 24px;
            margin-bottom: 10px;
            text-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Field Label and Value */
        .infoRow {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 8px;
        }
        .infoLabel {
            font-weight: bold;
            color: #2c3e50;
            flex: 1;
        }
        .infoValue {
            color: #7f8c8d;
            text-align: right;
            flex: 2;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .infoRow {
                flex-direction: column;
                align-items: flex-start;
            }
            .infoValue {
                text-align: left;
                margin-top: 4px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Blur -->
    <div id="overlayBlur" onclick="closeModal()"></div>

    <!-- Popup Container -->
    <div id="modalContainer">
        <div class="modalContent">
            <h2>Resident Details</h2>
            <button class="btnClose" onclick="closeModal()">&times;</button>

            <!-- Scrollable Content Container -->
            <div class="scrollContent" id="residentInfoContent">
                <!-- Resident Details will be populated here by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        function viewResident(residentId) {
            console.log(residentId);
            // Show background blur and popup
            document.getElementById("overlayBlur").style.display = "block";
            document.getElementById("modalContainer").style.display = "block";

            // AJAX request to fetch resident details
            fetch('../Resident_Profiling/get_resident_details.php?resident_id=' + residentId)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                    } else {
                        const birthday = new Date(data.birthday);
                        const formattedBirthday = birthday.toLocaleDateString('en-US', {
                                                            year: 'numeric',
                                                            month: 'long',
                                                            day: 'numeric'
                                                        });
                        document.getElementById("residentInfoContent").innerHTML = `
                            <div class="infoRow"><span class="infoLabel">Name:</span><span class="infoValue">${data.name}</span></div>
                            <div class="infoRow"><span class="infoLabel">Resident ID:</span><span class="infoValue">${data.resident_id}</span></div>
                            <div class="infoRow"><span class="infoLabel">Sex:</span><span class="infoValue">${data.sex}</span></div>
                            <div class="infoRow"><span class="infoLabel">Birthday:</span><span class="infoValue">${formattedBirthday}</span></div>
                            <div class="infoRow"><span class="infoLabel">Age:</span><span class="infoValue">${data.age}</span></div>
                            <div class="infoRow"><span class="infoLabel">Phone:</span><span class="infoValue">${data.phone}</span></div>
                            <div class="infoRow"><span class="infoLabel">Civil Status:</span><span class="infoValue">${data.status}</span></div>
                            <div class="infoRow"><span class="infoLabel">Religion:</span><span class="infoValue">${data.religion}</span></div>
                            <div class="infoRow"><span class="infoLabel">Citizenship:</span><span class="infoValue">${data.citizenship}</span></div>
                            <div class="infoRow"><span class="infoLabel">Address:</span><span class="infoValue">${data.address}</span></div>
                            <div class="infoRow"><span class="infoLabel">Occupation Status:</span><span class="infoValue">${data.occupation_status}</span></div>
                            <div class="infoRow"><span class="infoLabel">Occupation:</span><span class="infoValue">${data.occupation}</span></div>
                        `;
                    }
                })
                .catch(error => {
                    alert('Error fetching resident details');
                    console.error('Error:', error);
                });
        }

        function closeModal() {
            // Hide background blur and popup
            document.getElementById("overlayBlur").style.display = "none";
            document.getElementById("modalContainer").style.display = "none";
        }
    </script>
</body>
</html>
