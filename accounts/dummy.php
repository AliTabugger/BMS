<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resident Search</title>
    <style>
        /* Basic styling for recommendations and modal */
        #recommendations {
            list-style-type: none;
            padding: 0;
            border: 1px solid #ddd;
            max-height: 150px;
            overflow-y: auto;
            display: none;
            position: absolute;
            width: 100%;
            background-color: white;
            z-index: 100;
        }

        #recommendations div {
            padding: 8px;
            cursor: pointer;
        }

        #recommendations div:hover {
            background-color: #f0f0f0;
        }

        /* Modal styling */
        #residentModal {
            display: none;
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            max-width: 300px;
        }
    </style>
</head>
<body>
    <h2>Resident Search</h2>
    <!-- Search input field -->
    <label for="name">Search by Name:</label>
    <input type="text" id="name" placeholder="Enter resident name">
    
    <!-- Recommendations container -->
    <div id="recommendations"></div>

    <!-- Resident details modal -->
    <div id="residentModal">
        <h3>Resident Details</h3>
        <p id="modalName"></p>
        <p id="modalAddress"></p>
        <p id="modalSex"></p>
        <p id="modalBirthdate"></p>
        <button onclick="closeModal()">Close</button>
    </div>

    <script>
        let debounceTimer;

        // Fetch recommendations based on input
        document.getElementById('name').addEventListener('input', function(event) {
            clearTimeout(debounceTimer);

            const query = event.target.value.trim();
            if (query.length > 0) {
                debounceTimer = setTimeout(() => {
                    fetchRecommendations(query);
                }, 500);
            } else {
                document.getElementById('recommendations').style.display = 'none';
            }
        });

        function fetchRecommendations(query) {
            fetch(`../accounts/server_dummy.php?query=${query}`)
                .then(response => response.json())
                .then(data => {
                    const recommendationsContainer = document.getElementById('recommendations');
                    recommendationsContainer.innerHTML = '';
                    recommendationsContainer.style.display = 'block';

                    if (data.length > 0) {
                        data.forEach(resident => {
                            const recommendationItem = document.createElement('div');
                            recommendationItem.textContent = resident.fullName;

                            recommendationItem.addEventListener('click', function() {
                                showResidentDetails(resident);
                            });

                            recommendationsContainer.appendChild(recommendationItem);
                        });
                    } else {
                        recommendationsContainer.innerHTML = '<div>No results found.</div>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching recommendations:', err);
                    document.getElementById('recommendations').innerHTML = '<div>Error fetching results.</div>';
                });
        }

        function showResidentDetails(resident) {
            document.getElementById('modalName').textContent = `Name: ${resident.fullName}`;
            document.getElementById('modalAddress').textContent = `Address: ${resident.address}`;
            document.getElementById('modalSex').textContent = `Sex: ${resident.sex}`;
            document.getElementById('modalBirthdate').textContent = `Birthdate: ${resident.birthdate}`;
            
            document.getElementById('residentModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('residentModal').style.display = 'none';
        }
    </script>
</body>
</html>
