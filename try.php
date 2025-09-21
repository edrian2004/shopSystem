<!DOCTYPE html>
<html lang="en">

    <?php
      $pdo = new PDO('sqlite:User.db');

      print_r($pdo);


      try {
        // Connect to the SQLite database
        $pdo = new PDO('sqlite:User.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
        // Prepare an insert query
        $insertQuery = "INSERT INTO User (UserName, Password) VALUES (:UserName, :Password)";
        $statement = $pdo->prepare($insertQuery);
    
        // Bind parameters
        $statement->bindParam(':UserName', $userName);
        $statement->bindParam(':Password', $password);
    
        // Set values for the parameters
        $userName = "exampleUser";
        $password = password_hash("examplePassword", PASSWORD_BCRYPT); // Hashing the password for security
    
        // Execute the query
        $statement->execute();
        echo "New user added successfully.";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
?>