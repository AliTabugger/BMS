<?php
session_start();
include '../database/db.php';
include '../alert/alert.php';

if(isset($_SESSION["released"]) && $_SESSION["released"] = "yes") {
    echo "<script> showPopup('Released', 'Selected Document/s Released'); </script>";
    unset($_SESSION["released"]);
}

// Fetch data from the database
$sql = "SELECT 
            r.request_id, 
            r.resident_id, 
            r.form_id, 
            r.request_date, 
            r.status, 
            f.form_name,
            CONCAT(res.first_name, ' ', res.middle_name, ' ', res.last_name) AS full_name
        FROM form_request r
        LEFT JOIN form f ON r.form_id = f.form_id
        LEFT JOIN resident res ON r.resident_id = res.resident_id";
$result = $conn->query($sql);
?>

<div id="peaceContainer">
    <div id="peaceTop">
        <div class="peace">
            <h1>Document Requests</h1>
            
        </div>
        <div id="length"> 
            
        <button id="view-released-documents" onclick="location.href='../Dashboard/dashboard.php?id=released'">View Released Documents</button>
        <button id="show-inactive" style="margin-left: 10px; font-size: 14px;" onclick="location.href='../Dashboard/dashboard.php?id=clearance'">Request Document</button>
            

            
            <label for="search-input" style="margin-left: 400px;" id="search">Search: <input type="text" id="search-input"></label>
        </div>
        <hr>
    </div>

    <div id="table">
    <form method="POST" id="yawa" action="../ClearanceAndForm/release_documents.php" target="_blank" onsubmit="return handleFormSubmit()">
        <table border="1" id="incidentsTable">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll" /></th>
                    <th>Request ID</th>
                    <th>Resident Name</th>
                    <th>Form ID</th>
                    <th>Request Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr data-request-id="<?= $row['request_id']; ?>">
                            <td><input type="checkbox" name="request_ids[]" value="<?= $row['request_id']; ?>" class="rowCheckbox" /></td>
                            <td><?= $row['request_id']; ?></td>
                            <td><?= htmlspecialchars($row['full_name']); ?></td>
                            <td><?= $row['form_name']; ?></td>
                            <td><?= date("F j, Y", strtotime($row['request_date'])); ?></td>
                            <td>
                                <button type="button" class="removeButton" onclick="removeRequest(<?= $row['request_id']; ?>)">Remove</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No data found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <button type="submit" id="releaseButton" disabled>Release</button>
    </form>
</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectAllCheckbox = document.getElementById("selectAll");
    const releaseButton = document.getElementById("releaseButton");
    const searchInput = document.getElementById("search-input");
    const tableRows = document.querySelectorAll("#tableBody tr");

    // Add listeners to individual row checkboxes
    const rowCheckboxes = document.querySelectorAll(".rowCheckbox");
    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener("change", toggleReleaseButton);
    });

    // Handle "Select All" checkbox
    selectAllCheckbox.addEventListener("change", function () {
        rowCheckboxes.forEach(checkbox => (checkbox.checked = selectAllCheckbox.checked));
        toggleReleaseButton();
    });

    // Enable/disable release button based on checkboxes
    function toggleReleaseButton() {
        const anyChecked = Array.from(rowCheckboxes).some(checkbox => checkbox.checked);
        releaseButton.disabled = !anyChecked;
    }

    // Search functionality
    searchInput.addEventListener("input", function () {
        const query = searchInput.value.toLowerCase();

        tableRows.forEach(row => {
            const nameCell = row.querySelector("td:nth-child(3)").textContent.toLowerCase(); // Resident Name
            const dateCell = row.querySelector("td:nth-child(5)").textContent.toLowerCase(); // Request Date

            if (nameCell.includes(query) || dateCell.includes(query)) {
                row.style.display = ""; // Show matching rows
            } else {
                row.style.display = "none"; // Hide non-matching rows
            }
        });
    });
});

function handleFormSubmit() {
    const form = document.getElementById("yawa");

    setTimeout(() => {
        
        location.reload(); 

        
    }, 500); 

    return true; 
    
}

function removeRequest(request_id) {
    // Show confirmation message
    if (confirm("Are you sure you want to remove this request?")) {
        // Create a new XMLHttpRequest object
        var xhr = new XMLHttpRequest();

        // Open the request to remove_request.php, passing the request_id as a parameter
        xhr.open("GET", "../ClearanceAndForm/remove_request.php?request_id=" + request_id, true);

        // Set up the response handler
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    // Parse the JSON response from the PHP file
                    var response = JSON.parse(xhr.responseText);

                    if (response.success) {
                        // Successfully deleted the request; you can remove the corresponding item from the DOM
                        alert("Request successfully removed!");
                        // Optionally, remove the request row from the list
                        document.getElementById("request_row_" + request_id).remove();

                        // Redirect to the specified address instead of reloading the page
                        
                    } else {
                        // There was an error
                        alert("Failed to remove the request. Error: " + response.error);
                    }
                } else {
                    alert("An error occurred. Please try again later.");
                }
            }
        };

        // Send the request
        xhr.send();
        window.location.href = "../Dashboard/dashboard.php?id=document_status";

    }
}


</script>
