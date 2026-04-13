<?php
include('connectDB.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $team_name = $conn->real_escape_string($_POST['team_name']);
    $coach = $conn->real_escape_string($_POST['coach']);
    $player_name = $conn->real_escape_string($_POST['player_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $number_of_players = intval($_POST['number_of_players']);
    $league = $conn->real_escape_string($_POST['league']);
    $championships_won = intval($_POST['championships_won']);
    
    $sql = "INSERT INTO esports_teams (team_name, coach, player_name, role, number_of_players, league, championships_won, isActive)
            VALUES ('$team_name', '$coach', '$player_name', '$role', $number_of_players, '$league', $championships_won, 1)";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Esports Team</title>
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
    <h2>Add New Esports Team</h2>
    <form method="POST" action="">
        <label>Team Name:</label>
        <input type="text" name="team_name" required />
        
        <label>Coach:</label>
        <input type="text" name="coach" required />
        
        <label>Player Name:</label>
        <input type="text" name="player_name" required />
        
        <label>Role:</label>
        <input type="text" name="role" required />
        
        <label>Number of Players:</label>
        <input type="number" name="number_of_players" min="1" required />
        
        <label>League:</label>
        <input type="text" name="league" required />
        
        <label>Championships Won:</label>
        <input type="number" name="championships_won" min="0" required />
        
        <input type="submit" value="Add Team" />
    </form>
    <br/>
    <a href="index.php">Back to Teams List</a>
</body>
</html>