<?php
$dsn = 'mysql:host=localhost;dbname=dbEsports;charset=utf8';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$league = isset($_GET['league']) ? trim($_GET['league']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'team_name';
$order = isset($_GET['order']) ? strtoupper($_GET['order']) : 'ASC';

$allowed_sorts = ['team_name', 'coach', 'number_of_players', 'championships_won'];
$allowed_orders = ['ASC', 'DESC'];

if (!in_array($sort, $allowed_sorts)) {
    $sort = 'team_name';
}
if (!in_array($order, $allowed_orders)) {
    $order = 'ASC';
}

$sql = "SELECT * FROM esports_teams WHERE isActive = 1";
$params = [];

if (!empty($search)) {
    $search_term = "%$search%";
    $sql .= " AND (team_name LIKE :search OR coach LIKE :search OR player_name LIKE :search OR league LIKE :search)";
    $params[':search'] = $search_term;
}

if (!empty($league)) {
    $sql .= " AND league = :league";
    $params[':league'] = $league;
}

$sql .= " ORDER BY $sort $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

$leagues_stmt = $pdo->query("SELECT DISTINCT league FROM esports_teams WHERE isActive = 1 ORDER BY league");
$leagues = $leagues_stmt->fetchAll(PDO::FETCH_COLUMN);

function sortLink($column, $label, $currentSort, $currentOrder, $search, $league) {
    $newOrder = 'ASC';
    if ($column === $currentSort) {
        $newOrder = ($currentOrder === 'ASC') ? 'DESC' : 'ASC';
    }
    
    $params = [
        'search' => $search,
        'league' => $league,
        'sort' => $column,
        'order' => $newOrder
    ];
    $query = http_build_query($params);
    return "<a href=\"?{$query}\">{$label}</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esports Teams Search</title>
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
        th a {
            text-decoration: none;
            color: #000;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .search-form {
            margin: 20px 0;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .search-form label {
            margin-right: 10px;
        }
        .search-form input, .search-form select {
            padding: 5px;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <h2>Search Esports Teams</h2>
    <a href="index.php">Back to Full List</a> <br><br>
    
    <!-- Search Form -->
    <div class="search-form">
        <form method="get" action="search.php">
            <label>Search:</label>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
            
            <label>League:</label>
            <select name="league">
                <option value="">All Leagues</option>
                <?php foreach ($leagues as $league_option): ?>
                    <option value="<?= htmlspecialchars($league_option) ?>" 
                        <?= ($league_option == $league) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($league_option) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <input type="submit" value="Search">
            <a href="search.php">Reset</a>
        </form>
    </div>
    
    <?php if (count($teams) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th><?= sortLink('team_name', 'Team Name', $sort, $order, $search, $league) ?></th>
                    <th><?= sortLink('coach', 'Coach', $sort, $order, $search, $league) ?></th>
                    <th>Player Name</th>
                    <th>Role</th>
                    <th>Players</th>
                    <th>League</th>
                    <th><?= sortLink('championships_won', 'Championships', $sort, $order, $search, $league) ?></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teams as $team): ?>
                    <tr>
                        <td><?= htmlspecialchars($team['team_name']) ?></td>
                        <td><?= htmlspecialchars($team['coach']) ?></td>
                        <td><?= htmlspecialchars($team['player_name']) ?></td>
                        <td><?= htmlspecialchars($team['role']) ?></td>
                        <td><?= htmlspecialchars($team['number_of_players']) ?></td>
                        <td><?= htmlspecialchars($team['league']) ?></td>
                        <td><?= htmlspecialchars($team['championships_won']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $team['id'] ?>">Edit</a> |
                            <a href="delete.php?id=<?= $team['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this team?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No teams found matching your criteria.</p>
    <?php endif; ?>
</body>
</html>