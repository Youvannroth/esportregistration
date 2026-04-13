CREATE TABLE esports_teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    coach VARCHAR(100) NOT NULL,
    player_name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    number_of_players INT NOT NULL,
    league VARCHAR(100) NOT NULL,
    championships_won INT DEFAULT 0,
    isActive TINYINT DEFAULT 1
);