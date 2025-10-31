<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Find Employee</title>
</head>

<body>
    <h2>Find an Employee Record</h2>
    <hr>

    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include 'credentials.php';

    // Connect to MySQL
    $conn = new mysqli('localhost', 'lab99', 'lab999', 'employees' );
    if ($conn->connect_error) {
        die("MySQL Connection Failed: " . $conn->connect_error);
    }
    echo "MySQL Connection Succeeded<br><br>";

    // Check if 'lastname' is passed in the URL
    if (isset($_GET["lastname"])) {
        $lastname = $_GET["lastname"];
        echo "Searching for: " . htmlspecialchars($lastname) . "<br><br>";

        // Run the query
        $sql = "SELECT first_name, last_name, hire_date FROM employees WHERE last_name = '$lastname'";
        echo "SQL Query: " . $sql . "<br><br>";

        $result = $conn->query($sql);

        if (!$result) {
            die("Query Failed: " . $conn->error);
        }

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "Employee: " . htmlspecialchars($row["first_name"]) . " " . htmlspecialchars($row["last_name"]) . " | Hire Date: " . htmlspecialchars($row["hire_date"]) . "<br>";
            }
        } else {
            echo "No Records Found.<br>";
        }
    } else {
        echo "No 'lastname' parameter was provided.<br>";
    }

    $conn->close();
    ?>
</body>
</html>

