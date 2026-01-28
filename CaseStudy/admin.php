<?php
    // Start session
    session_start();

    // Database configuration
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "complaintsystemdb";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get filter values
    $filterDepartment = isset($_GET['department']) ? $_GET['department'] : '';
    $filterCategory = isset($_GET['category']) ? $_GET['category'] : '';

    // Build SQL query with filters
    $sql = "SELECT * FROM complaints WHERE 1=1";

    if (!empty($filterDepartment)) {
        $sql .= " AND department = '" . $conn->real_escape_string($filterDepartment) . "'";
    }

    if (!empty($filterCategory)) {
        $sql .= " AND category = '" . $conn->real_escape_string($filterCategory) . "'";
    }

    $sql .= " ORDER BY submitted_date DESC";

    $result = $conn->query($sql);

    // Count total complaints
    $totalComplaints = $result->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Complaint Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>JPP Admin Dashboard</h1>
            <p>Student Complaint Management System</p>
        </div>

        <div class="content">
            <div class="stats">
                <div class="stats-info">
                    <h3><?php echo $totalComplaints; ?></h3>
                    <p>Total Complaints<?php if(!empty($filterDepartment) || !empty($filterCategory)) echo " (Filtered)"; ?></p>
                </div>
            </div>

            <div class="filter-section">
                <h3>Filter Complaints</h3>
                <form method="GET" action="admin.php" class="filter-form">
                    <div class="filter-group">
                        <label>Department</label>
                        <select name="department">
                            <option value="">All Departments</option>
                            <option value="JTMK" <?php if($filterDepartment == 'JTMK') echo 'selected'; ?>>JTMK</option>
                            <option value="JKE" <?php if($filterDepartment == 'JKE') echo 'selected'; ?>>JKE</option>
                            <option value="JP" <?php if($filterDepartment == 'JP') echo 'selected'; ?>>JP</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="">All Categories</option>
                            <option value="Bullying" <?php if($filterCategory == 'Bullying') echo 'selected'; ?>>Bullying</option>
                            <option value="Vape" <?php if($filterCategory == 'Vape') echo 'selected'; ?>>Vaping</option>
                            <option value="Discipline" <?php if($filterCategory == 'Discipline') echo 'selected'; ?>>Discipline</option>
                            <option value="Facility" <?php if($filterCategory == 'Facility') echo 'selected'; ?>>Facility</option>
                            <option value="Others" <?php if($filterCategory == 'Others') echo 'selected'; ?>>Others</option>
                        </select>
                    </div>

                    <button type="submit" class="filter-btn">Apply Filter</button>
                    <a href="admin.php" class="reset-btn">Reset</a>
                </form>
            </div>

            <div class="actions">
                <a href="view_csv.php" class="btn">View CSV Log File</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Date</th>
                            <th>Department</th>
                            <th>Category</th>
                            <th>Anonymous</th>
                            <th>Student Name</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><strong>" . htmlspecialchars($row['report_id']) . "</strong></td>";
                                echo "<td>" . date("d/m/Y H:i", strtotime($row['submitted_date'])) . "</td>";
                                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['category']) . "</td>";
                                
                                // Anonymous badge
                                $badgeClass = ($row['anonymous'] == 'Yes') ? 'badge-yes' : 'badge-no';
                                echo "<td><span class='badge " . $badgeClass . "'>" . htmlspecialchars($row['anonymous']) . "</span></td>";
                                
                                // Show name only if not anonymous
                                if ($row['anonymous'] == 'Yes') {
                                    echo "<td><em>Anonymous</em></td>";
                                } else {
                                    echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                                }
                                
                                echo "<td class='description-cell' title='" . htmlspecialchars($row['description']) . "'>" . htmlspecialchars($row['description']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='no-data'>No complaints found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

<?php
    // Close connection
    $conn->close();
?>