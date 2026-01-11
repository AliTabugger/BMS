<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pop-up Modal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        /* Button to open the modal */
        .open-modal-btn {
            margin: 20px;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }

        /* Modal overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        /* Modal box */
        .modal-box {
            background-color: white;
            width: 300px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: red;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 50%;
            width: 25px;
            height: 25px;
        }

        /* Input fields */
        .modal-box input {
            display: block;
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .submit-btn {
            background-color: #28A745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- Trigger Button -->
    <button class="open-modal-btn" onclick="openModal(1)">Edit Announcement (ID: 1)</button>

    <!-- Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-box">
            <form action="../announcements/submit_edit.php" method="post">
                <button class="close-btn" onclick="closeModal()">×</button>
                <h2 Style="color: black;">Edit Announcement</h2>
                <input type="text" name="id_edit" id="id" style="display: none;" />
                <input type="text" name="title_edit" id="title" placeholder="Enter Title" />
                <input type="text" name="content_edit" id="content" placeholder="Enter Content" />
                <button class="submit-btn" type="submit">Save</button>
            </form>
        </div>

    </div>

    <script>
        // Open Modal and Fetch Data
        function openModal(id) {
            // Display the modal
            document.getElementById('modalOverlay').style.display = 'flex';

            // AJAX Request to fetch announcement data
            fetch(`../announcements/fetch_announcement_edit.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('title').value = data.title || '';
                    document.getElementById('content').value = data.content || '';
                    document.getElementById('id').value = data.id || '';
                })
                .catch(error => {
                    console.error('Error fetching announcement data:', error);
                    alert('Failed to load announcement details.');
                });
        }

        // Close Modal
        function closeModal() {
            document.getElementById('modalOverlay').style.display = 'none';
        }

        // Dummy submit function
        
    </script>
</body>
</html>
