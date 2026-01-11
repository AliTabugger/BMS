<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation Modal with Redirect</title>
    <style>
        /* Modal container */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        /* Modal content */
        .modal-content {
            position: relative;
            margin: 15% auto;
            padding: 20px;
            width: 300px;
            background-color: white;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-content button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-yes {
            background-color: #4CAF50;
            color: white;
        }

        .btn-no {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Example Button to Trigger Modal -->
    <button type="button" onclick="openYesModal('Confirmation', 'Are you sure you want to proceed?')">Generate Document</button>

    <!-- Modal structure -->
    <div id="confirmationModal" class="modal" role="dialog">
        <div class="modal-content" role="document">
            <h3 id="modalTitle">Title</h3>
            <p id="modalMessage">Message</p>
            <button class="btn-yes" type="button" onclick="proceedAction()">Yes</button>
            <button class="btn-no" type="button" onclick="closeYesModal()">No</button>
        </div>
    </div>

    <!-- Form for Document Generation -->
    <form id="documentForm" style="display:none;">
        <input type="hidden" name="clearanceSelect" value="1">
        <input type="hidden" name="name" value="John Doe">
        <input type="hidden" name="address" value="123 Street Name">
        <!-- Add other required fields dynamically as needed -->
    </form>

    <script>
        /**
         * Open the modal with dynamic title and message
         * @param {string} title - Title of the modal
         * @param {string} message - Message in the modal
         */
        function openYesModal(title, message) {
            document.getElementById("modalTitle").innerText = title;
            document.getElementById("modalMessage").innerText = message;
            document.getElementById("confirmationModal").style.display = "block";
        }

        /**
         * Close the modal without proceeding.
         */
        function closeYesModal() {
            document.getElementById("confirmationModal").style.display = "none";
        }

        /**
         * Proceed with document generation using AJAX
         */
        function proceedAction() {
            // Serialize form data
            const formData = new FormData(document.getElementById("documentForm"));

            // Send data via AJAX
            fetch("../ClearanceAndForm/print_doc.php", {
                method: "POST",
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    return response.blob(); // Expect file response
                }
                throw new Error("Failed to generate document.");
            })
            .then(blob => {
                // Create a download link for the document
                const link = document.createElement("a");
                link.href = window.URL.createObjectURL(blob);
                link.download = "generated_document.docx"; // Set custom filename
                link.click();
            })
            .catch(error => {
                console.error(error);
                alert("Document generation failed. Please try again.");
            });

            closeYesModal(); // Close the modal
        }
    </script>
</body>
</html>
