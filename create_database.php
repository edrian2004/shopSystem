<?php
// Create a new SQLite database file (Users.db) if it doesn't exist
$pdo = new PDO('sqlite:Users.db');

// Create the User_Tbl table if it doesn't exist
$sql = "
CREATE TABLE IF NOT EXISTS User_Tbl (
    User_ID INTEGER PRIMARY KEY AUTOINCREMENT,
    User_Name TEXT NOT NULL UNIQUE,
    User_Password TEXT NOT NULL
);
";

// Execute the SQL to create the table
$pdo->exec($sql);

echo "Database and table created successfully.";
?>
