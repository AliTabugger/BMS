<div id="peaceContainer">
    <div id="peaceTop">
        <div class="peace">
            <h1>Resident Reports</h1>
        </div>
        <div id="length">
            <label for="reportSelector" id="reportLabel">
                Select Report:
                <select id="reportSelector" onchange="fetchReport()" class="form-control form-control-sm">
                    <option value="resident_demographics">Resident Demographics Report</option>
                    <option value="age_distribution">Age Group Distribution</option>
                    <option value="residents_by_purok">Residents by Purok or Barangay</option>
                </select>
            </label>
            <label id="search" for="search-input">
                Search: <input type="text" id="search-input" class="form-control form-control-sm">
            </label>
        </div>
        <hr>
    </div>

    <div id="table">
        <table border="1" id="incidentsTable">
            <thead id="residentsHeader"></thead>
            <tbody id="tableBody"></tbody>
        </table>
    </div>
</div>

<script>
    function fetchReport() {
        const reportType = document.getElementById("reportSelector").value;

        // Adjust the endpoint based on your implementation
        fetch(`../Resident_Profiling/fetchResidentReport.php?type=${reportType}`)
            .then(response => response.json())
            .then(data => {
                const tableHeader = document.getElementById("residentsHeader");
                const tableBody = document.getElementById("tableBody");
                
                // Clear existing table content
                tableHeader.innerHTML = "";
                tableBody.innerHTML = "";

                if (data && data.headers && data.rows) {
                    // Populate table headers
                    const headerRow = document.createElement("tr");
                    data.headers.forEach(header => {
                        const th = document.createElement("th");
                        th.textContent = header;
                        headerRow.appendChild(th);
                    });
                    tableHeader.appendChild(headerRow);

                    // Populate table rows
                    data.rows.forEach(row => {
                        const tr = document.createElement("tr");
                        row.forEach(cell => {
                            const td = document.createElement("td");
                            td.textContent = cell;
                            tr.appendChild(td);
                        });
                        tableBody.appendChild(tr);
                    });
                } else {
                    const noDataRow = document.createElement("tr");
                    const noDataCell = document.createElement("td");
                    noDataCell.colSpan = 5;
                    noDataCell.textContent = "No data available";
                    noDataRow.appendChild(noDataCell);
                    tableBody.appendChild(noDataRow);
                }
            })
            .catch(error => console.error("Error fetching report:", error));
    }

    document.addEventListener("DOMContentLoaded", () => {
        fetchReport(); // Automatically fetch the default report when the page loads
    });
</script>
