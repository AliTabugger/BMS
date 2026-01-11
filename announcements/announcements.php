<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

#basta {
  margin-bottom: 15px;
  display: flex;
  flex-direction: row;
}

#announce h2 {
  color: black;
}

#announce{
  margin-top: 170px;
  display: flex;
  flex-direction: column;
  z-index: -1;
}

.announcement-actions button {
  padding-top: 5px;
  padding-left: 8px;
  padding-bottom: 5px;
  padding-right: 8px;
}

.announcement-photo img {
  width: 150px;
  z-index: -1;
}

.announcement-content {
  margin-left: 50px;
  width: 450px;

}



        /* General Reset */
body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f5f5f5;
}

/* Add Announcement Button */
.open-popup-btn {
  font-size: 1em;
  color: #fff;
  background-color: #28a745;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s;
}

.open-popup-btn:hover {
  background-color: #218838;
}

/* Pop-Up Overlay */
.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 15000;
}

/* Pop-Up Content */
.popup {
  background-color: #fff;
  padding: 20px;
  padding-right: 40px;
  border-radius: 8px;
  width: 400px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

.popup-title {
  margin: 0 0 15px;
  font-size: 1.5em;
  color: #333;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  font-weight: bold;
  align-items: center;
  margin-bottom: 5px;
  color: #555;
}

.yaturds label{
  display: flex;
  flex-direction: column;
  font-weight: bold;
  color: #555;
  max-height: 200px; /* Adjust this value as needed *//* Enables vertical scrolling */
  padding-right: 10px; /* Optional: Adds space for the scrollbar */
  align-items: center;
}










.form-group input,
.form-group textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1em;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #007bff;
}

.form-actions {
  display: flex;
  justify-content: space-between;
}

.btn {
  padding: 10px 15px;
  font-size: 1em;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.submit-btn {
  background-color: #007bff;
}

.submit-btn:hover {
  background-color: #0056b3;
}

.cancel-btn {
  background-color: #dc3545;
}

.cancel-btn:hover {
  background-color: #a71d2a;
}

<style>
    .btn {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    /* Styling for the Edit button */
    .edit-btn {
        background-color: #28a745; /* Green color */
        color: white;
    }

    .edit-btn:hover {
        background-color: #218838;
        transform: scale(1.05); /* Slightly enlarges the button on hover */
    }

    /* Styling for the Remove button */
    .remove-btn {
        background-color: #dc3545; /* Red color */
        color: white;
    }

    .remove-btn:hover {
        background-color: #c82333;
        transform: scale(1.05); /* Slightly enlarges the button on hover */
    }

    /* Optional: Adding a subtle shadow for both buttons */
    .btn {
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn:active {
        transform: scale(0.95); /* Slightly shrinks the button on click */
    }
</style>



    </style>
    
</head>
<body>
  
<?php
    include "../announcements/insert_announcement.php";
    include "../announcements/edit_pop.php";
    
    ?>
    <!-- Add Announcement Button -->

    <!-- Pop-Up Modal -->
    <div class="popup-overlay" id="popupOverlay">
    <div class="popup">
        <h2 class="popup-title">Add New Announcement</h2>
        <form id="addAnnouncementForm" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="announcementTitle">Title</label>
            <input type="text" id="announcementTitle" name="title" placeholder="Enter announcement title" required>
        </div>
        <div class="form-group">
            <label for="announcementContent">Content</label>
            <textarea id="announcementContent" name="content" placeholder="Enter announcement content" rows="5" required></textarea>
        </div>
        <div class="yaturds">
        <h3 for="receipient">Recipient</h3><br>
        <label>
            <input type="checkbox" id="all"> All
        </label>

        <label>
            <input type="checkbox" name="recipients[]" id="captain" value="5"> Barangay Captain
        </label>
        
        <label>
            <input type="checkbox" name="recipients[]" id="secretary" value="1"> Secretary
        </label>
        
        <label>
            <input type="checkbox" name="recipients[]" id="treasurer" value="3"> Treasurer
        </label>
        
        </div>

        <div class="form-group">
            <label for="announcementImage">Image</label>
            <input type="file" id="announcementImage" name="img" accept="image/*">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn submit-btn">Submit</button>
            <button type="button" class="btn cancel-btn" id="closePopup">Cancel</button>
        </div>
        </form>
    </div>
    </div>


    <div id="peaceContainer">
        <div id="peaceTop">
                <div class="peace">
                    <h2>Announcements</h2>
                    <button class="open-popup-btn">Add Announcement</button>
                </div>

                <div id="length">
                    <label for="">
                        Show
                        <select name="blotter_table_length" aria-controls="blotter_table" class="form-control form-control-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        Entries
                    </label>

                    <label id="search" for="">Search: <input type="text"></label>
                    <hr>
                </div>
            </div>

            <div>

        </div>

        <div id="announce">
        <div id="basta">
            <div class="announcement-photo">
                <img src="../assets/Lanao.png" alt="Announcement Photo">
            </div>
            <div class="announcement-content">
                <h2 class="announcement-title">Announcement Title</h2>
                <p class="announcement-message">
                This is the message for the announcement. It contains all the details you'd like to share.
                This is the message for the announcement. It contains all the details you'd like to share.
                This is the message for the announcement. It contains all the details you'd like to share.
                This is the message for the announcement. It contains all the details you'd like to share.
                
                </p>
                <br>
                <div class="announcement-actions">
                <button class="btn edit-btn">Edit</button>
                
                <button class="btn remove-btn">Remove</button>
                </div>
                <hr>
            </div>
        </div>
        
           
        </div>

<script>
            // Get elements
const openPopupBtn = document.querySelector('.open-popup-btn');
const popupOverlay = document.getElementById('popupOverlay');
const closePopup = document.getElementById('closePopup');

// Open pop-up
openPopupBtn.addEventListener('click', () => {
  popupOverlay.style.display = 'flex';
});

// Close pop-up
closePopup.addEventListener('click', () => {
  popupOverlay.style.display = 'none';
});

// Optional: Close pop-up on outside click
popupOverlay.addEventListener('click', (e) => {
  if (e.target === popupOverlay) {
    popupOverlay.style.display = 'none';
  }
});

// Get all checkboxes
const allCheckbox = document.getElementById('all');
const otherCheckboxes = document.querySelectorAll('#captain, #secretary, #treasurer');

// Add event listener to the "All" checkbox
allCheckbox.addEventListener('change', () => {
  if (allCheckbox.checked) {
    otherCheckboxes.forEach(checkbox => {
      checkbox.checked = true;
    });
  } else {
    otherCheckboxes.forEach(checkbox => {
      checkbox.checked = false;
    });
  }
});

// Add event listeners to individual checkboxes to update the "All" checkbox
otherCheckboxes.forEach(checkbox => {
  checkbox.addEventListener('change', () => {
    if (Array.from(otherCheckboxes).every(checkbox => checkbox.checked)) {
      allCheckbox.checked = true;
    } else {
      allCheckbox.checked = false;
    }
  });
});

async function fetchUserAnnouncements() {
  

  const response = await fetch('../announcements/fetch_announcements.php');
  const announcements = await response.json();
  renderAnnouncements(announcements);
}

function renderAnnouncements(announcements) {


  const container = document.getElementById('announce');
  container.innerHTML = ""; // Clear previous announcements

  announcements.forEach(announcement => {
  

    const isCreator = announcement.created_by == "<?php echo $officialID; ?>";
    const role = isCreator ? "Created by You" : "Sent to You";

    const imgSrc = announcement.img || '../assets/Lanao.png'; // Fallback for missing images

    const announcementHTML = `
    <div id="basta">
        <div class="announcement-photo">
          <img src="${imgSrc}" alt="Announcement Photo">
        </div>
        <div class="announcement-content">
          <h2 class="announcement-title">${announcement.title}</h2>
          <p class="announcement-message">${announcement.content}</p>
          <small><i>${role}</i></small>
          <div class="announcement-actions">
            ${isCreator ? `<button class="btn edit-btn" onclick="openModal(${announcement.announcement_id})">Edit</button>` : ""}
            <button class="btn remove-btn" onclick="removeAnnouncement(${announcement.announcement_id})">Remove</button>
          </div>
          <hr>
        </div>
      </div>
    `;
    container.innerHTML += announcementHTML;

  });
}

document.addEventListener('DOMContentLoaded', fetchUserAnnouncements);

async function removeAnnouncement(announcementId) {
    if (confirm("Are you sure you want to delete this announcement?")) {
        try {
            const response = await fetch('../announcements/delete_announcement.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ announcementId })
            });

            const result = await response.json();

            if (result.success) {
                alert('Announcement deleted successfully!');
                fetchUserAnnouncements(); // Refresh the announcements list
            } else {
                alert('Failed to delete the announcement: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while deleting the announcement.');
        }
    }
}








        </script>
    </div>
    

        
</body>
</html>