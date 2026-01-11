<?php
session_start();
include '../database/db.php';
include '../alert/alert.php';

// Fetch data from the form_release table and join with form table
$sql = "SELECT 
            fr.release_id,
            fr.resident_id,
            fr.form_id,
            fr.release_date,
            f.form_price,
            fr.release_by,
            CONCAT(res.first_name, ' ', res.middle_name, ' ', res.last_name) AS full_name,
            f.form_name
        FROM form_release fr
        LEFT JOIN resident res ON fr.resident_id = res.resident_id
        LEFT JOIN form f ON fr.form_id = f.form_id"; // Join with form table
$result = $conn->query($sql);
?>

<div id="peaceContainer">
    <div id="peaceTop" >
        <div class="peace" >
            <h1>Document Released</h1>
        </div>
        <div id="length">

        <button id="view-documents" onclick="location.href='../Dashboard/dashboard.php?id=document_status'">View Requests</button>
        <button id="show-inactive" style="margin-left: 10px; font-size: 14px;" onclick="location.href='../Dashboard/dashboard.php?id=clearance'">Request Document</button>
            <label style="margin-left: 500px;" for="search-input" id="search">Search: <input type="text" id="search-input"></label>
            <hr style="border: 1px solid #4CAF50;">
        </div>
    </div>

   

    <div id="table" >
        <form method="POST" target="_blank">
            <table border="1" id="incidentsTable">
                <thead id="residentsHeader" >
                    <tr>
                        <th>Release ID</th>
                        <th>Resident Name</th>
                        <th>Form Name</th> 
                        <th>Release Date</th>
                        <th>Form Price</th>
                        <th>Released By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['release_id']; ?></td>
                                <td><?= htmlspecialchars($row['full_name']); ?></td>
                                <td><?= htmlspecialchars($row['form_name']); ?></td> 
                                <td><?= date("F j, Y", strtotime($row['release_date'])); ?></td>
                                <td><?= htmlspecialchars("P".$row['form_price']); ?></td> 
                                <td><?= htmlspecialchars($row['release_by']); ?></td>
                                <td>
                                    <button type="submit" name="release_id" onclick="window.open('../ClearanceAndForm/preview_document.php?request_id=<?= $row['release_id']; ?>', '_blank');"
                                    class="previewBtn">Preview</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No data found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-input");
    const tableBody = document.getElementById("tableBody");

    
    searchInput.addEventListener("input", function () {
        const filter = searchInput.value.toLowerCase();
        const rows = tableBody.getElementsByTagName("tr");

        Array.from(rows).forEach(row => {
            const nameCell = row.cells[1]?.textContent.toLowerCase(); 
            const dateCell = row.cells[3]?.textContent.toLowerCase(); 

            const match = nameCell.includes(filter) || dateCell.includes(filter);
            row.style.display = match ? "" : "none";
        });
    });
});
</script>
