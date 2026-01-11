<?php
session_start();
include '../database/db.php';
$o_id = $_SESSION['role_id'];

// Query to fetch all SMS logs and related data
$sql = "SELECT 
    sl.sms_log_id, 
    sl.announcement_id, 
    sl.created_date, 
    sl.send_date, 
    sl.status, 
    sl.message, 
    a.title, 
    a.content, 
    o.phone 
FROM 
    announcement_sms_logs sl 
JOIN 
    announcements a ON sl.announcement_id = a.announcement_id
LEFT JOIN 
    officials o ON sl.official_id = o.official_id
WHERE 
    sl.official_id = $o_id;";

$result = $conn->query($sql);
?>

<div id="peaceContainer">
<style>
/* General Styling */

/* Table Styling */
#smsLogsTable {
  width: 50%;
  border-collapse: collapse;
  background-color: #fff;
  margin-top: 10px;
}

#smsLogsTable th,
#smsLogsTable td {
  text-align: center;
  padding: 10px;
  border: 1px solid #ddd;
}

#smsLogsTable th {
  background-color: darkblue;
  color: #fff;
  font-weight: bold;
}

#smsLogsTable td {
  font-size: 14px;
  color: #333;
}

.status {
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: bold;
}

.status.sent {
  background-color: #d4edda;
  color: #155724;
}

.status.failed {
  background-color: #f8d7da;
  color: #721c24;
}

/* Button Styling */
.btn {
  padding: 5px 10px;
  font-size: 12px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.edit-btn {
  background-color: #007bff;
  color: #fff;
}

.edit-btn:hover {
  background-color: #0056b3;
}

.remove-btn {
  background-color: #dc3545;
  color: #fff;
}

.remove-btn:hover {
  background-color: #a71d2a;
}
</style>
  <div id="peaceTop">
    <div class="peace">
      <h2>SMS Logs</h2>
      <button class="open-popup-btn">Add SMS Log</button>
    </div>

    <div id="length">
      <label id="search" for="">
        Search: <input type="text" placeholder="Search SMS Logs" onkeyup="searchLogs(this.value)">
      </label>
      <hr>
    </div>
  </div>

  <div id="table">
    <table id="smsLogsTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Announcement ID</th>
          <th>Message</th>
          <th>Status</th>
          <th>Send Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['sms_log_id'] ?></td>
              <td><?= $row['announcement_id'] ?></td>
              <td><?= $row['message'] ?></td>
              <td><span class="status <?= $row['status'] == 'SENT' ? 'sent' : 'failed' ?>"><?= $row['status'] ?></span></td>
              <td><?= $row['created_date'] ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7">No SMS logs found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  function searchLogs(query) {
    // Implement AJAX or filter the table using JavaScript
    const rows = document.querySelectorAll('#smsLogsTable tbody tr');
    rows.forEach(row => {
      const cells = Array.from(row.cells);
      const matches = cells.some(cell => cell.textContent.toLowerCase().includes(query.toLowerCase()));
      row.style.display = matches ? '' : 'none';
    });
  }
</script>
