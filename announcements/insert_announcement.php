<?php
   require __DIR__ . "/vendor/autoload.php";

   use Dotenv\Dotenv;
   use Infobip\Configuration;
   use Infobip\Api\SmsApi;
   use Infobip\Model\SmsDestination;
   use Infobip\Model\SmsTextualMessage;
   use Infobip\Model\SmsAdvancedTextualRequest;

session_start();
$officialID = $_SESSION['official_id'];
$role_id = $_SESSION['role_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include '../database/db.php';

 

    // Load environment variables for SMS
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    $base_url = $_ENV['BASE_URL'];
    $api_key = $_ENV['API_KEY'];
    $configuration = new Configuration(host: $base_url, apiKey: $api_key);
    $api = new SmsApi(config: $configuration);

    // Get form data
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $created_by = $officialID; // Replace with the current user ID or session value
    $recipients = isset($_POST['recipients']) ? $_POST['recipients'] : [];

    // Handle image upload
    $img = null; // Initialize the image variable
    if (!empty($_FILES['img']['tmp_name'])) {
        $img = file_get_contents($_FILES['img']['tmp_name']); // Read binary content
    }

    // Insert into announcements table with the binary image content
    $sql = "INSERT INTO announcements (created_date, title, content, created_by, img) 
            VALUES (NOW(), ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Bind parameters to the prepared statement
    $stmt->bind_param("ssis", $title, $content, $created_by, $img);

    if ($stmt->execute()) {
        $announcement_id = $stmt->insert_id; // Get the ID of the inserted announcement

        // Insert into announcement_receiver table for each recipient and send SMS
        foreach ($recipients as $official_id) {
            $official_id = $conn->real_escape_string($official_id); // Sanitize input
            $receiverSql = "INSERT INTO announcement_receiver (official_id, is_notified, announcement_id) 
                            VALUES ('$official_id', 0, '$announcement_id')";
            if ($conn->query($receiverSql)) {
                // Retrieve phone number based on role_id
                $phoneQuery = "SELECT phone FROM officials WHERE position = '$official_id'";
                $phoneResult = $conn->query($phoneQuery);
                if ($phoneResult->num_rows > 0) {
                    $row = $phoneResult->fetch_assoc();
                    $phoneNumber = $row['phone'];

                    // Prepare and send SMS
                    $destination = new SmsDestination(to: $phoneNumber);
                    $message = new SmsTextualMessage(
                        destinations: [$destination],
                        text: "Announcement: $title:\n\n$content",
                    );
                    $request = new SmsAdvancedTextualRequest(messages: [$message]);
                    try {
                        $api->sendSmsMessage($request);
                        // Log SMS status in announcement_sms_logs
                        $logSql = "INSERT INTO announcement_sms_logs (announcement_id, official_id, created_date, status, message) 
                                   VALUES ('$announcement_id', '$role_id', NOW(), 'sent', 'Announcement: $title\n\n$content')";
                        $conn->query($logSql);
                    } catch (Exception $e) {
                        // Log failed SMS
                        $logSql = "INSERT INTO announcement_sms_logs (announcement_id, official_id, created_date, status, message) 
                                   VALUES ('$announcement_id', '$role_id', NOW(), 'failed', 'Announcement: $title')";
                        $conn->query($logSql);
                    }
                }
            }
        }

        echo "Announcement added and SMS sent successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
