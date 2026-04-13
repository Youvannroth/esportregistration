<?php
include('connectDB.php');

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $team_name = $conn->real_escape_string($_POST['team_name']);
    $coach = $conn->real_escape_string($_POST['coach']);
    $player_name = $conn->real_escape_string($_POST['player_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $number_of_players = intval($_POST['number_of_players']);
    $league = $conn->real_escape_string($_POST['league']);
    $championships_won = intval($_POST['championships_won']);
    
    $sql = "UPDATE esports_teams SET 
            team_name='$team_name', 
            coach='$coach', 
            player_name='$player_name', 
            role='$role', 
            number_of_players=$number_of_players, 
            league='$league', 
            championships_won=$championships_won 
            WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM esports_teams WHERE id = $id AND isActive = 1";
$result = $conn->query($sql);
$team = $result->fetch_assoc();

if (!$team) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Esports Team</title>
    <style>
        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        input[type="submit"] {
            margin-top: 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Edit Esports Team</h2>
    <form method="post" action="">
        <label>Team Name:</label>
        <input type="text" name="team_name" value="<?= htmlspecialchars($team['team_name']); ?>" required />
        
        <label>Coach:</label>
        <input type="text" name="coach" value="<?= htmlspecialchars($team['coach']); ?>" required />
        
        <label>Player Name:</label>
        <input type="text" name="player_name" value="<?= htmlspecialchars($team['player_name']); ?>" required />
        
        <label>Role:</label>
        <input type="text" name="role" value="<?= htmlspecialchars($team['role']); ?>" required />
        
        <label>Number of Players:</label>
        <input type="number" name="number_of_players" min="1" value="<?= htmlspecialchars($team['number_of_players']); ?>" required />
        
        <label>League:</label>
        <input type="text" name="league" value="<?= htmlspecialchars($team['league']); ?>" required />
        
        <label>Championships Won:</label>
        <input type="number" name="championships_won" min="0" value="<?= htmlspecialchars($team['championships_won']); ?>" required />
        
        <input type="submit" value="Update Team" />
    </form>
    <br/>
    <a href="index.php">Back to Teams List</a>
</body>
</html>