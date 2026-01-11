<style>
    .modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 85px;
    padding-left: 490px;

}

.modal h2 {
    color: black;
}

.sheeshButton {
    background-color: transparent;
    width: 20%;
    color: black;
    margin-left: 380px;
    border-radius: 5px;
}

.modal-content {
    background-color: #fefefe;
    padding: 20px;
    border: 1px solid #888;
    width: 30%;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.close {
    position: absolute;
    right: 10px;
    top: 10px;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
}

/* Style for the More Options Button */


/* The Dropdown Menu */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #fff;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 5px;
    margin-top: 5px;
}

/* Dropdown Links */
.dropdown-content a {
    color: black;
    padding: 8px 16px;
    text-decoration: none;
    display: block;
    font-size: 14px;
}

/* Change color on hover */
.dropdown-content a:hover {
    background-color: #f1f1f1;
}

/* Show the dropdown on hover */
.action-buttons:hover .dropdown-content {
    display: block;
}

/* Dropdown Container */
.status-dropdown {
    position: relative;
    display: inline-block;
    text-align: left;
}

/* Dropdown Button */



/* Dropdown Options */
.dropdown-options {
    display: none;
    position: absolute;
    background-color: #fff;
    min-width: 200px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 1;
    border-radius: 4px;
    margin-top: 5px;
    overflow: hidden;
}

/* Each Dropdown Option */
.dropdown-option {
    padding: 8px 16px;
    font-size: 14px;
    color: #333;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s;
}

/* Last Option Without Border */
.dropdown-option:last-child {
    border-bottom: none;
}

/* Hover Effects */
.dropdown-option:hover {
    background-color: #f5f5f5;
}

/* Show Dropdown on Hover */
.status-dropdown:hover .dropdown-options {
    display: block;
}



</style>

<!-- Modal -->
<div id="scheduleModal" class="modal" style="display:none;">
    <div class="modal-content">
        
        <form id="scheduleForm" method="post" action="../PeaceAndOrder/print_blotter.php" target="_blank">
            <button class="sheeshButton" onclick="closeModal()">X</button>
            <h2>Schedule Incident</h2>
            
            <label for="incident_title">Incident Title:</label>
            <input type="text" id="incident_title" name="incident_title" readonly>

            <input type="number" id="blotter_id" name="blotter_id" style="display: none;" required>

            <label for="time">Time:</label>
            <input type="time" id="time" name="time" value="12:00" required>

            <label for="scheduled_day">Day:</label>
            <input type="number" id="scheduled_day" name="scheduled_day" required>
            
            <label for="scheduled_month">Month:</label>
            <input type="number" id="scheduled_month" name="scheduled_month" required>
            
            <label for="scheduled_year">Year:</label>
            <input type="number" id="scheduled_year" name="scheduled_year" required>
            
            <button type="submit">Submit</button>
        </form>
    </div>
</div>




<?php
// Include your database connection
include '../database/db.php';
include '../alert/alert.php';

// Start session
session_start();


$sql = "SELECT 
        b.blotter_id AS incident_no,
        b.incident_title,
        bt.type_name AS blotter_type,
        -- Fetch complainant's name (resident or non-resident)
        (SELECT 
            CASE 
                WHEN bp1.resident_id IS NOT NULL THEN 
                    CONCAT(r1.first_name, ' ', r1.last_name)
                ELSE 
                    nr1.name
            END 
         FROM blotter_parties bp1
         LEFT JOIN resident r1 ON bp1.resident_id = r1.resident_id
         LEFT JOIN blotter_non_resident nr1 ON bp1.non_resident_id = nr1.non_resident_id
         WHERE bp1.role = 'complainant' AND bp1.blotter_id = b.blotter_id
         LIMIT 1) AS complainant,
         
        -- Fetch offenders' names (residents or non-residents)
        (SELECT GROUP_CONCAT(
            CASE 
                WHEN bp2.resident_id IS NOT NULL THEN 
                    CONCAT(r2.first_name, ' ', r2.last_name)
                ELSE 
                    nr2.name
            END 
            SEPARATOR ', ')
         FROM blotter_parties bp2
         LEFT JOIN resident r2 ON bp2.resident_id = r2.resident_id
         LEFT JOIN blotter_non_resident nr2 ON bp2.non_resident_id = nr2.non_resident_id
         WHERE bp2.role = 'defendant' AND bp2.blotter_id = b.blotter_id
        ) AS offenders,
        
        -- Complainant type (Resident or Non-Resident)
        (SELECT 
            CASE 
                WHEN bp1.resident_id IS NOT NULL THEN 'Resident'
                ELSE 'Non-Resident'
            END
         FROM blotter_parties bp1
         WHERE bp1.role = 'complainant' AND bp1.blotter_id = b.blotter_id
         LIMIT 1) AS complainant_type,
         
        b.reporting_person_id,
        b.incident_date AS date_occurred,
        b.incident_time AS time_occurred,
        b.description,
        bs.status_name AS status
    FROM blotter b
    LEFT JOIN blotter_type bt ON b.blotter_type_id = bt.blotter_type_id
    LEFT JOIN blotter_status bs ON b.status_id = bs.status_id
    ORDER BY b.incident_date DESC, b.incident_time DESC";

$result = $conn->query($sql);
?>

<div id="peaceContainer">
    <style>
        
    </style>

    <div id="peaceTop">
        <div class="peace">
            <h2>Peace & Order (List of Incidents)</h2>
            <button onclick="location.href='../Dashboard/dashboard.php?id=newIncident'">
                <i class="fa-solid fa-plus"></i> New Incident
            </button>
        </div>

        <div id="length">
            <label for="">
                Sort By <i class="fa-solid fa-sort"></i>
                <select name="blotter_table_length" aria-controls="blotter_table" class="form-control form-control-sm">
                    <option value="10">Complainant</option>
                    <option value="25">Offender</option>
                    <option value="50">Date</option>
                </select>
            </label>

            <label id="search" for="">
        Search: <input type="text" id="searchInput" oninput="searchIncidents()" placeholder="Search complainant or offender">
    </label>
            <hr>
        </div>
    </div>
    

    <div id="table">
        <table border="1" id="incidentsTable">
            <thead id="incidentsHeader">
                <tr >
                    <th>Incident No.</th>
                    <th>Blotter Type</th>
                    <th>Complainant</th>
                    <th>Offender/s</th>
                    <th>Complainant Type</th>
                    <th>Date Occurred</th>
                    <th>Time Occurred</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            
            
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['incident_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['blotter_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['complainant']); ?></td>
                        <td><?php echo htmlspecialchars($row['offenders']); ?></td>
                        <td><?php echo htmlspecialchars($row['complainant_type']); ?></td>
                        <td><?php echo htmlspecialchars(date('F j, Y', strtotime($row['date_occurred']))); ?></td>
                        <td><?php echo htmlspecialchars(date('h:i A', strtotime($row['time_occurred']))); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>
    <div class="status-dropdown">
        <button class="status-btn">
            <?php echo htmlspecialchars($row['status']); ?> <i class="fa-solid fa-caret-down"></i>
        </button>
        <div class="dropdown-options">
            <div class="dropdown-option" data-value="1">Mediated</div>
            <div class="dropdown-option" data-value="2">Conciliated</div>
            <div class="dropdown-option" data-value="3">Arbitrated (Decision)</div>
            <div class="dropdown-option" data-value="4">Arbitrated (Agreement)</div>
            <div class="dropdown-option" data-value="5">Dismissed</div>
            <div class="dropdown-option" data-value="6">Certified Case (Unresolved)</div>
            <div class="dropdown-option" data-value="7">Recorded</div>
        </div>
    </div>
</td>

                        <td>
    <div class="action-buttons">
        <!-- More Options Dropdown -->
        <button class="more-options-btn">
            <i class="fa-solid fa-bars"></i> <!-- 3 dots icon -->
        </button>
        <!-- Dropdown Menu -->
        <div class="dropdown-content">
            <a href="../Dashboard/dashboard.php?id=newPerson&blotter_id=<?php echo $row['incident_no']; ?>">
                <i class="fa-solid fa-plus"></i> New Person Involve
            </a>
            <a href="../Dashboard/dashboard.php?id=viewPerson&blotter_id=<?php echo $row['incident_no']; ?>">
                <i class="fa-solid fa-eye"></i> View Persons Involve
            </a>
            <a href="../Dashboard/dashboard.php?id=editIncident&blotter_id=<?php echo $row['incident_no']; ?>">
                <i class="fa-solid fa-pen"></i> Edit
            </a>
            <a  onclick="openModal('<?php echo $row['incident_no']; ?>', '<?php echo $row['incident_title']; ?>')">
                <i class="fa-solid fa-print"></i> Print
            </a>
        </div>
    </div>
</td>


<script>
    function openModal(blotter_id, title) {
    document.getElementById('scheduleModal').style.display = 'block';
    document.getElementById('blotter_id').value = blotter_id;
    document.getElementById('incident_title').value = title;
    
    // Example to prefill the incident titl // Replace with fetched data
}

function closeModal() {
    document.getElementById('scheduleModal').style.display = 'none';
}

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.more-options-btn')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.style.display === 'block') {
                    openDropdown.style.display = 'none';
                }
            }
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const dropdownOptions = document.querySelectorAll('.dropdown-option');

        dropdownOptions.forEach(option => {
            option.addEventListener('click', function () {
                const newValue = this.dataset.value;
                const statusButton = this.closest('.status-dropdown').querySelector('.status-btn');
                const incidentId = this.closest('tr').querySelector('td:first-child').textContent.trim();

                // Update the UI
                statusButton.textContent = this.textContent + ' ';
                const icon = document.createElement('i');
                icon.classList.add('fa-solid', 'fa-caret-down');
                statusButton.appendChild(icon);

                // Update the database via AJAX
                updateStatusInDB(incidentId, newValue);
            });
        });
    });

    function updateStatusInDB(incidentId, statusId) {
        console.log(incidentId + " " + statusId);
        fetch('../PeaceAndOrder/update_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ incidentId, statusId }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showPopup("Update Success", "Incident status update successfull");
            } else {
                alert('Failed to update status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the status.');
        });
    }




</script>


                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">No incidents found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php
$conn->close();
?>

<script>
    function searchIncidents() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('incidentsTable');
        const rows = table.getElementsByTagName('tr');

        // Skip the header row
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let rowContainsSearchTerm = false;

            // Check each cell in the row for the search term
            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell.textContent.toLowerCase().includes(filter)) {
                    rowContainsSearchTerm = true;
                    break;
                }
            }

            // Show or hide the row based on the search term
            row.style.display = rowContainsSearchTerm ? '' : 'none';
        }
    }

    function sortIncidents() {
    const table = document.getElementById("incidentsTable");
    const rows = Array.from(table.rows).slice(1); // Skip header row
    const criteria = document.getElementById("sortCriteria").value;

    rows.sort((a, b) => {
        const getValue = (row, columnIndex) => 
            row.cells[columnIndex].textContent.trim().toLowerCase();

        let compareA, compareB;
        switch (criteria) {
            case "complainant":
                compareA = getValue(a, 2); // Complainant column
                compareB = getValue(b, 2);
                break;
            case "offender":
                compareA = getValue(a, 3); // Offender column
                compareB = getValue(b, 3);
                break;
            case "date":
                compareA = new Date(getValue(a, 5)); // Date Occurred column
                compareB = new Date(getValue(b, 5));
                break;
            default:
                return 0; // No sorting
        }

        if (compareA < compareB) return -1;
        if (compareA > compareB) return 1;
        return 0;
    });

    // Re-append sorted rows to the table
    rows.forEach(row => table.appendChild(row));
}

</script>
