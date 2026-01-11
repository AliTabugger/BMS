<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blotter Details</title>
</head>
<body>
<?php
include "../database/db.php";

// Assuming database connection is already established
$blotter_id = $_GET['blotter_id']; // Get the blotter_id from the URL

// Fetch blotter details
$blotter_query = "SELECT bd.dispute_type AS case_type, 
                            b.incident_date, 
                            b.incident_time, 
                            b.incident_title AS incident_title
                        FROM blotter b
                        JOIN blotter_dispute bd ON b.blotter_id = bd.blotter_id
                        WHERE b.blotter_id = ?;
";

                  
$stmt = $conn->prepare($blotter_query);
$stmt->bind_param("i", $blotter_id);
$stmt->execute();
$blotter_result = $stmt->get_result();
$blotter = $blotter_result->fetch_assoc();

// Fetch parties involved
// Updated query to fetch parties involved
$parties_query = "SELECT 
    CASE 
        WHEN p.resident_id IS NOT NULL THEN CONCAT(r.last_name, ', ', r.first_name, ' ', 
             IFNULL(CONCAT(SUBSTRING(r.middle_name, 1, 1), '.'), ''), 
             ' ', IFNULL(r.suffix_id, ''))
        ELSE n.name 
    END AS name,
    CASE 
        WHEN p.resident_id IS NOT NULL THEN g.gender_Name
        ELSE (SELECT gender_Name FROM ref_gender WHERE gender_ID = n.gender_id) 
    END AS gender,
    p.role,
    p.description,
    p.party_id
FROM blotter_parties p
LEFT JOIN resident r ON p.resident_id = r.resident_id
LEFT JOIN ref_gender g ON r.gender_id = g.gender_id
LEFT JOIN blotter_non_resident n ON p.non_resident_id = n.non_resident_id
WHERE p.blotter_id = ?";

$stmt = $conn->prepare($parties_query);
$stmt->bind_param("i", $blotter_id);
$stmt->execute();
$parties_result = $stmt->get_result();
?>

<form action="" method="POST">
    <div id="peaceContainer">
        <div id="peaceTop">
        <h1>List of Persons Involved</h1>

<!-- Blotter Details -->
        <label for="">Case</label>
        <input type="text" name="case" value="<?php echo htmlspecialchars($blotter['case_type']); ?>">

        <label for="">Incident Title</label>
        <input type="text" name="incidentTitle" value="<?php echo htmlspecialchars($blotter['incident_title']); ?>"><br><br>

        <label for="">Date of Incident</label>
        <input type="text" name="incidentDate" value="<?php echo htmlspecialchars($blotter['incident_date']); ?>">

        <label for="">Time of Incident</label>
        <input type="text" name="incidentTime" value="<?php echo htmlspecialchars($blotter['incident_time']); ?>"><br>

        </div>
        
        <div id="personTable">
        <table border="1" id="personInvolveTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>description</th>
                    <th>Person Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($party = $parties_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($party['name']); ?></td>
                    <td><?php echo htmlspecialchars($party['gender']); ?></td>
                    <td><?php echo htmlspecialchars($party['description']); ?></td>
                    <td><?php echo htmlspecialchars($party['role']); ?></td>
                    <td align="center">
                        <button type="button" onclick="location.href='../Dashboard/dashboard.php?id=edit_person&party_id=<?php echo $party['party_id']; ?>&blotter_id=<?php echo $blotter_id ?>'">Edit</button>
                        <button type="button" onclick="location.href='../PeaceAndOrder/remove_person.php?partyID=<?php echo $party['party_id']; ?>&blotter_id=<?php echo $blotter_id ?>'">Remove</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        
    </div>
</form>

<script>
    function editPerson(residentName) {
        alert("Edit details for " + residentName);
    }
</script>
</body>
</html>
