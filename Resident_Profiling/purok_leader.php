<style>
    /* Modal Styling */
#purokLeadersModal {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
    z-index: 1000;
}

.modal-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    max-width: 600px;
    margin: 50px auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    position: relative;
    max-height: 80vh; /* Limit height to 80% of the viewport */
    overflow-y: auto; /* Enable vertical scrolling */
}

.modal-container h3 {
    font-size: 20px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}

.purok-group {
    margin-bottom: 20px;
}

#purokLeadersForm label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 8px;
}

#purokLeadersForm input[type="text"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

.suggestions {
    list-style: none;
    padding: 0;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    max-height: 150px;
    overflow-y: auto;
    background-color: #fff;
    z-index: 1001; /* Ensure it appears above other elements */
    position: absolute;
}

.suggestions li {
    padding: 8px;
    cursor: pointer;
    background-color: #fff;
    border-bottom: 1px solid #eee;
}

.suggestions li:last-child {
    border-bottom: none;
}

.suggestions li:hover {
    background-color: #f0f0f0;
}

#purokLeadersForm button {
    display: inline-block;
    padding: 10px 20px;
    margin: 10px 5px 0 0;
    border: none;
    background-color: #007bff;
    color: #fff;
    font-size: 14px;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#purokLeadersForm button:hover {
    background-color: #0056b3;
}

#purokLeadersForm button[type="button"] {
    background-color: #6c757d;
}

#purokLeadersForm button[type="button"]:hover {
    background-color: #5a6268;
}

/* Responsive Design */
@media (max-width: 600px) {
    .modal-container {
        width: 90%;
    }
}

</style>

<?php
// Database connection

// Query to fetch purok leaders
$query = "SELECT purok, resident_name FROM purok_leader";
$result = $conn->query($query);

// Prepare the data for rendering
$purokLeaders = [];

while ($row = $result->fetch_assoc()) {
    $purokLeaders[$row['purok']] = $row['resident_name'];
}


?>




<!-- Modal for Purok Leaders -->
<!-- Modal for Purok Leaders -->
<div id="purokLeadersModal">
    <div class="modal-container">
        <h3>Assign Purok Leaders</h3>
        <form id="purokLeadersForm" class="modal-form">
            <!-- Purok Groups -->
            <div class="purok-group">
                <label for="inputNamePurok1">Purok 1 Name</label>
                <input type="text" id="inputNamePurok1" name="purok1Name" value="<?php echo $purokLeaders[1]; ?>"  autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok1')">
                <ul id="inputNamePurok1complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok2">Purok 2 Name</label>
                <input type="text" id="inputNamePurok2" value="<?php echo isset($purokLeaders[2]) ? htmlspecialchars($purokLeaders[2]) : ''; ?>"  name="purok2Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok2')">
                <ul id="inputNamePurok2complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok3">Purok 3 Name</label>
                <input type="text" id="inputNamePurok3" value="<?php echo isset($purokLeaders[3]) ? htmlspecialchars($purokLeaders[3]) : ''; ?>"  name="purok3Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok3')">
                <ul id="inputNamePurok3complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok4">Purok 4 Name</label>
                <input type="text" id="inputNamePurok4" value="<?php echo isset($purokLeaders[4]) ? htmlspecialchars($purokLeaders[4]) : ''; ?>"  name="purok4Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok4')">
                <ul id="inputNamePurok4complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok5">Purok 5 Name</label>
                <input type="text" id="inputNamePurok5" value="<?php echo isset($purokLeaders[5]) ? htmlspecialchars($purokLeaders[5]) : ''; ?>"  name="purok5Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok5')">
                <ul id="inputNamePurok5complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok6">Purok 6 Name</label>
                <input type="text" id="inputNamePurok6" value="<?php echo isset($purokLeaders[6]) ? htmlspecialchars($purokLeaders[6]) : ''; ?>"  name="purok6Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok6')">
                <ul id="inputNamePurok6complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok7">Purok 7 Name</label>
                <input type="text" id="inputNamePurok7" value="<?php echo isset($purokLeaders[7]) ? htmlspecialchars($purokLeaders[7]) : ''; ?>"  name="purok7Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok7')">
                <ul id="inputNamePurok7complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <div class="purok-group">
                <label for="inputNamePurok8">Purok 8 Name</label>
                <input type="text" id="inputNamePurok8" value="<?php echo isset($purokLeaders[8]) ? htmlspecialchars($purokLeaders[8]) : ''; ?>"  name="purok8Name" autocomplete="nofill" 
                    oninput="fetchResidentSuggestions(this.value, 'complainant', 'inputNamePurok8')">
                <ul id="inputNamePurok8complainantSuggestionsList" class="suggestions"></ul>
            </div>

            <!-- Action Buttons -->
            <button type="submit">Save</button>
            <button type="button" onclick="closePurokLeadersModal()">Cancel</button>
        </form>
    </div>
</div>





<script>
function openPurokLeadersModal() {
    const modal = document.getElementById('purokLeadersModal');
    modal.style.display = 'block';
}

function fetchResidentSuggestions(query, type, id) {
    if (!query.trim()) {
        clearSuggestions(type, id);
        return;
    }

    fetch('../accounts/fetch_resident_details.php?query=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            displayResidentSuggestions(data, type, id);
        })
        .catch(error => console.error('Error fetching suggestions:', error));
}

function displayResidentSuggestions(data, type, id) {
    const suggestionsList = document.getElementById(id + type + 'SuggestionsList');
    clearSuggestions(type, id);

    data.forEach(resident => {
        const suggestionItem = document.createElement('li');
        suggestionItem.textContent = resident.fullName;

        // Click to select
        suggestionItem.addEventListener('click', () => {
            document.getElementById(id).value = resident.fullName; // Set input value
            console.log('Selected Resident ID:', resident.resident_id); // Log resident ID for further processing
            clearSuggestions(type, id); // Clear suggestions
        });

        suggestionsList.appendChild(suggestionItem);
    });
}

function clearSuggestions(type, id) {
    const suggestionsList = document.getElementById(id + type + 'SuggestionsList');
    suggestionsList.innerHTML = '';
}

function closePurokLeadersModal() {
    document.getElementById('purokLeadersModal').style.display = 'none';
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
    tooltip.style.left = `${suggestionItem.offsetLeft + suggestionItem.offsetWidth}px`;
    tooltip.style.top = `${suggestionItem.offsetTop}px`;

    suggestionItem.appendChild(tooltip);
}

function closeTooltip() {
    const tooltip = document.querySelector('.tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

document.getElementById('purokLeadersForm').addEventListener('submit', function (e) {
    e.preventDefault();

    // Collect form data
    const formData = new FormData(this);

    // Send data to the server
    fetch('../Resident_Profiling/update_purok.php', {
        method: 'POST',
        body: formData,
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                closePurokLeadersModal(); // Close modal after success
            } else {
                alert('Failed to update purok leaders. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
});


</script>
