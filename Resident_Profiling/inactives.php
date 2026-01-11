<?php
include '../database/db.php';
include "view_profile.php";
include "add_resident.php";
include "update_resident.php";

 // Include your database connection file

// Fetch resident data with reference tables
$sql = "SELECT 
    r.resident_id, 
    r.first_name, 
    r.last_name, 
    r.middle_name, 
    r.suffix_id, 
    r.gender_id, 
    r.religion_id, 
    r.marital_id, 
    r.status, 
    r.occupation_id,
    r.other_occ_id, -- Include the other_occ_id for reference
    r.birthdate, 
    r.address_id, 
    g.gender_name, 
    rl.religion_name, 
    ms.marital_name, 
    -- Use CASE to determine occupation name
    CASE 
        WHEN r.occupation_id IS NOT NULL THEN o.occupation_name
        WHEN r.other_occ_id IS NOT NULL THEN oo.occ_name
        ELSE 'Unemployed' -- Default or fallback occupation name
    END AS occupation_name,
    a.address_Unit_Room_Floor_num, 
    a.address_BuildingName, 
    a.address_Lot_No, 
    a.address_Block_No, 
    a.address_Phase_No, 
    a.address_House_No, 
    a.address_Street_Name, 
    a.address_Subdivision, 
    a.country_ID, 
    a.region_ID, 
    a.province_ID, 
    a.citymun_ID, 
    a.brgy_ID, 
    a.purok_ID
FROM resident r
LEFT JOIN ref_gender g ON r.gender_id = g.gender_id
LEFT JOIN ref_religion rl ON r.religion_id = rl.religion_id
LEFT JOIN ref_marital_status ms ON r.marital_id = ms.marital_ID
LEFT JOIN ref_occupation o ON r.occupation_id = o.occupation_ID
LEFT JOIN other_occupation oo ON r.other_occ_id = oo.other_occ_id -- Join the other_occupation table
LEFT JOIN resident_address a ON r.address_id = a.address_ID
WHERE status = 'inactive';
";
        
$result = $conn->query($sql);
?>

<div id="peaceContainer">
    <div id="peaceTop">
        <div class="peace">
            <h1>Inactive Residents</h1>
            <button id="add-resident" onclick="openPopup()">Add Resident</button>
            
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
            
            <label for="search-input" id="search">Search: <input type="text" id="search-input"></label>
        </div>
        <hr>
    </div>

    <?php
    include "import_pop.php";
    ?>
    

    <div id="table">
    <table border="1" id="incidentsTable">
        <thead  id="residentsHeader">
            <tr >
                <th>Name</th>
                <th>Sex</th>
                <th>Religion</th>
                <th>Civil Status</th>
                <th>House No.</th>
                <th>Purok</th>
                <th>Occupation</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $suffix = "";
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    switch ($row['suffix_id']) {
                        case '1':
                            $suffix = "";
                            break;
                        case '2':
                            $suffix = "Jr.";
                            break;
                        case '3':
                            $suffix = "Sr.";
                            break;
                        
                        default:
                            # code...
                            break;
                    }
                    $fullName = $row['last_name'] . ', ' . $row['first_name'] . ' ' . ($row['middle_name'] ? substr($row['middle_name'], 0, 1) . '.' : '') . ' ' . $suffix;
                    ?>
                    <tr>
                        <td><?php echo $fullName; ?></td>
                        <td><?php echo $row['gender_name']; ?></td>
                        <td><?php echo $row['religion_name']; ?></td>
                        <td><?php echo $row['marital_name']; ?></td>
                        <td><?php echo $row['address_House_No']; ?></td>
                        <td><?php echo "Purok". " ". $row['purok_ID']; ?></td>
                        <td><?php echo $row['occupation_name']; ?></td>
                        <td><button onclick="viewResident(<?php echo $row['resident_id']; ?>)">View</button> 
                        <button class="edit-btn-r" onclick="openUniquePopup(<?php echo $row['resident_id']; ?>)">Edit</button></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6'>No data found</td></tr>";
            }
            ?>
            

<button class="styled-button"  onclick="openImportModal()">Import CSV</button>
<button class="styled-button" onclick="window.location.href='../Resident_Profiling/export.php'">Export CSV</button>
<button id="show-active" onclick="window.location.href=`dashboard.php?id=resident`;">Show Active</button>
        </tbody>
    </table>
    </div>
    



    
</div>

<script>
    function openPopup() {
        document.getElementById("popupContainer").style.display = "block";
        document.getElementById("backgroundBlur").style.display = "block";
    }

    function closePopup() {
        document.getElementById("popupContainer").style.display = "none";
        document.getElementById("backgroundBlur").style.display = "none";
        resetForm();
    }

    function resetForm() {
    document.getElementById('addForm').reset();

  }

    

    function closeUniquePopup() {
        document.getElementById("uniquePopupContainer").style.display = "none";
        document.getElementById("uniqueBackgroundBlur").style.display = "none";
    }


    document.getElementById('search-input').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#incidentsTable tbody tr');

        tableRows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            const houseNo = row.cells[4].textContent.toLowerCase();
            const purok = row.cells[5].textContent.toLowerCase();
            const occupation = row.cells[6].textContent.toLowerCase();


            // Check if the search value matches any column (name, purok, occupation)
            if (name.includes(searchValue) || houseNo.includes(searchValue) || purok.includes(searchValue) || occupation.includes(searchValue)) {
                row.style.display = ''; // Show row
            } else {
                row.style.display = 'none'; // Hide row
            }
        });
    });

   
</script>

