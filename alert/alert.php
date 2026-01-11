<style>
    /* Background blur effect */
#popup-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
    backdrop-filter: blur(5px); /* Blur the background */
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

/* Pop-up box styling */
.popup-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    
}

#popup-title {
    color: black;
}

/* Hide the pop-up by default */
#popup-container {
    display: none;
}

</style>

<div id="popup-container" class="popup hidden">
    <div class="popup-box">
        <h2 id="popup-title"></h2>
        <p id="popup-message"></p>
        <button onclick="closeAlertPopup()">OK</button>
    </div>
</div>

<script>
    // Function to show the pop-up with dynamic title and message
function showPopup(title, message) {
    document.getElementById('popup-title').textContent = title;
    document.getElementById('popup-message').textContent = message;
    document.getElementById('popup-container').style.display = 'flex';
}

// Function to close the pop-up
function closeAlertPopup() {
    document.getElementById('popup-container').style.display = 'none';
}

</script>