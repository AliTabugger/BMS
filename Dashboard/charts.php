<div class="container">
    <h2 id="chartsh2">Residents by Purok</h2>
    <canvas id="purokBarChart"></canvas>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch data from PHP script
        fetch('graphs.php') // Replace with the actual path
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('purokBarChart').getContext('2d');

                const purokData = {
                    labels: data.labels, // Dynamically populated labels
                    datasets: [{
                        label: 'Number of Residents (by Purok)',
                        data: data.data, // Dynamically populated data
                        backgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
                        ],
                        hoverBackgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
                        ]
                    }]
                };

                new Chart(ctx, {
                    type: 'bar',
                    data: purokData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    });
</script>

<div style="margin-left: 30px" class="container">
    <h2 id="chartsh2">Dispute Types</h2>
    <canvas id="disputeTypeChart"></canvas>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('dispute_data.php') // Replace with the actual path to your PHP script
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('disputeTypeChart').getContext('2d');

                const disputeData = {
                    labels: data.labels, // Dispute types (e.g., Criminal, Civil, Others)
                    datasets: [{
                        data: data.data, // Number of disputes for each type
                        backgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
                        ],
                        hoverBackgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
                        ]
                    }]
                };

                new Chart(ctx, {
                    type: 'pie', // Chart type
                    data: disputeData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                enabled: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    });
</script>



<div style="margin-left: 30px" class="container">
    <h2 id="chartsh2">Age Distribution of Residents</h2>
    <canvas id="ageDistributionChart"></canvas>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('age_distribution.php') // Replace with the actual path
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('ageDistributionChart').getContext('2d');

                const ageData = {
                    labels: data.labels, // Age groups
                    datasets: [{
                        label: 'Number of Residents',
                        data: data.data, // Resident counts
                        backgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0',
                            '#9966FF'
                        ],
                        hoverBackgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0',
                            '#9966FF'
                        ]
                    }]
                };

                new Chart(ctx, {
                    type: 'bar', // Use 'pie' or 'doughnut' for a different visualization
                    data: ageData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    });
</script>

