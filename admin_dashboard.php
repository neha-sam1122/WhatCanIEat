<?php
session_start();
include 'db.php';

// Restrict access to logged-in admins
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch users and activity logs
$users_query = "SELECT * FROM users";
$users = $conn->query($users_query);

// Check what columns actually exist in your users table
if ($users && $users->num_rows > 0) {
    $first_user = $users->fetch_assoc();
    $users->data_seek(0); // Reset the result pointer to the beginning
    
    // Get the actual column names from your table
    $user_columns = array_keys($first_user);
}

$activities = $conn->query("SELECT * FROM user_activity ORDER BY timestamp DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background:rgb(63, 122, 209);
            color: white;
        }
        a {
            color: blue;
            text-decoration: none;
            padding: 6px 10px;
        }
        a:hover {
            text-decoration: underline;
        }
        .logout {
            margin-top: 20px;
        }
        .profile-pic {
            max-width: 50px;
            max-height: 50px;
        }
        .password-cell {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .delete-btn {
            background:rgb(96, 88, 85);
            color: white;
        }
        .delete-btn:hover {
            background: darkred;
        }
        .logout-btn:hover {
            background: black;
            color: white;
        }


    </style>
</head>
<body>
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</p>
    
    <h3>Manage Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <?php 
            // Display column headers based on what exists in the database
            if (isset($user_columns)) {
                foreach ($user_columns as $column) {
                    if ($column != 'id') { // ID is already shown
                        echo "<th>" . htmlspecialchars(ucfirst($column)) . "</th>";
                    }
                }
            }
            ?>
            <th>Action</th>
        </tr>
        <?php if ($users && $users->num_rows > 0): ?>
            <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <?php 
                    foreach ($user_columns as $column) {
                        if ($column != 'id') { // ID is already shown
                            echo "<td>";
                            
                            // Check if the value is NULL before passing to htmlspecialchars
                            if ($user[$column] !== null) {
                                // Special handling for different column types
                                if ($column == 'profile_pic' && !empty($user[$column])) {
                                    // Display profile picture as an image if it exists
                                    echo "<img src='" . htmlspecialchars($user[$column]) . "' class='profile-pic' alt='Profile Picture'>";
                                } else if ($column == 'password') {
                                    // For password field, just show it with truncation
                                    echo "<div class='password-cell'>" . htmlspecialchars($user[$column]) . "</div>";
                                } else {
                                    // Regular text display for other fields
                                    echo htmlspecialchars($user[$column]);
                                }
                            } else {
                                echo "<em>N/A</em>";
                            }
                            
                            echo "</td>";
                        }
                    }
                    ?>
 <td><a href="?delete_user=<?= $user['id'] ?>" class="delete-btn">Delete</a></td>
 <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= count($user_columns) + 1 ?>">No users found</td>
            </tr>
        <?php endif; ?>
    </table>

    <h3>User Activity</h3>
    <table>
        <tr>
            <th>User ID</th>
            <th>Action</th>
            <th>Timestamp</th>
        </tr>
        <?php if ($activities && $activities->num_rows > 0): ?>
            <?php while ($activity = $activities->fetch_assoc()): ?>
                <tr>
                    <td><?= $activity['user_id'] !== null ? htmlspecialchars($activity['user_id']) : '<em>N/A</em>' ?></td>
                    <td><?= $activity['action'] !== null ? htmlspecialchars($activity['action']) : '<em>N/A</em>' ?></td>
                    <td><?= $activity['timestamp'] !== null ? htmlspecialchars($activity['timestamp']) : '<em>N/A</em>' ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No activity logs found</td>
            </tr>
        <?php endif; ?>
    </table>
    
    <a href="logout.php" class="logout-btn">Logout</a>

</body>
</html>