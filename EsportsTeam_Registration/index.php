<?php
include('connectDB.php');
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;
$limit = 10;
$offset = ($page - 1) * $limit;
$sql = "SELECT * FROM esports_teams WHERE isActive = 1 LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esports Teams List</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .pagination {
            display: inline-block;
            margin-top: 20px;
        }
        .pagination a {
            color: black;
            float: left;
            padding: 8px 16px;
            text-decoration: none;
            border: 1px solid #ddd;
        }
        .pagination a.active {
            background-color: #4CAF50;
            color: white;
            border: 1px solid #4CAF50;
        }
        .pagination a:hover:not(.active) {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h2>Esports Teams List:</h2>
    <a href="create.php">Add New Team</a> <br><br>
    
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Team Name</th>
                <th>Coach</th>
                <th>Player Name</th>
                <th>Role</th>
                <th>Players</th>
                <th>League</th>
                <th>Championships</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row['team_name']); ?></td>
                    <td><?= htmlspecialchars($row['coach']); ?></td>
                    <td><?= htmlspecialchars($row['player_name']); ?></td>
                    <td><?= htmlspecialchars($row['role']); ?></td>
                    <td><?= htmlspecialchars($row['number_of_players']); ?></td>
                    <td><?= htmlspecialchars($row['league']); ?></td>
                    <td><?= htmlspecialchars($row['championships_won']); ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                        <a href="delete.php?id=<?= $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this team?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No teams found.</p>
    <?php endif; ?>
    
    <?php 
    $sqlCount = "SELECT COUNT(*) AS total FROM esports_teams WHERE isActive = 1";
    $countResult = $conn->query($sqlCount);
    $totalRows = $countResult->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $limit);
    
    if ($totalPages > 1) {
        echo '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $page) {
                echo '<a class="active">' . $i . '</a>';
            } else {
                echo '<a href="index.php?page=' . $i . '">' . $i . '</a>';
            }
        }
        echo '</div>';
    }
    ?>
</body>
</html>