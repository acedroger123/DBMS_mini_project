<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "register";

    $conn = mysqli_connect($servername, $username, $password, $database);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if (isset($_POST['insert'])) {
	$employee_id = $_POST['employee_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $salary = $_POST['salary'];

        if (!empty($first_name) && !empty($last_name) && !empty($salary)) {
            $sql = "INSERT INTO Registration (employee_id, first_name, last_name, salary)
        	VALUES ($employee_id, '$first_name', '$last_name', $salary)";

            $result = mysqli_query($conn, $sql);

            if ($result) {
                echo "Data inserted successfully";
            } else {
                echo "Error inserting data: " . mysqli_error($conn);
            }
        } else {
            echo "Please enter mandatory data";
        }
    }

    if (isset($_POST['update'])) {
        $employee_id = $_POST['employee_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $salary = $_POST['salary'];

        if (!empty($employee_id) && !empty($first_name) && !empty($last_name) && !empty($salary)) {
            $sql = "UPDATE Registration 
                    SET first_name = '$first_name', last_name = '$last_name', salary = $salary 
                    WHERE employee_id = $employee_id";

            if (mysqli_query($conn, $sql)) {
                echo "Record updated successfully";
            } else {
                echo "Error updating record: " . mysqli_error($conn);
            }
        } else {
            echo "Please enter mandatory data";
        }
    }

    if (isset($_POST['delete'])) {
        $employee_id = $_POST['employee_id'];

        if (!empty($employee_id)) {
            $sql = "DELETE FROM Registration WHERE employee_id = $employee_id";

            if (mysqli_query($conn, $sql)) {
                echo "Record deleted successfully";
            } else {
                echo "Error deleting record: " . mysqli_error($conn);
            }
        } else {
            echo "Please enter Employee ID to delete";
        }
    }

    if (isset($_POST['display'])) {
        $employee_id = $_POST['employee_id'];
        $sql = "SELECT * FROM Registration WHERE employee_id = $employee_id";
        $result = mysqli_query($conn, $sql);
        $num = mysqli_num_rows($result);

        if ($num > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Employee ID</th><th>First Name</th><th>Last Name</th><th>Salary</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["employee_id"] . "</td>";
                echo "<td>" . $row["first_name"] . "</td>";
                echo "<td>" . $row["last_name"] . "</td>";
                echo "<td>" . $row["salary"] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "0 results found";
        }

        mysqli_close($conn);
    }
?>

<div id="form">
    <h1>Registration Form</h1>
    <form name="form" action="Registration.php" method="post">
        <label>Employee ID:</label>
        <input type="text" name="employee_id"><br><br>

        <label>First Name:</label>
        <input type="text" name="first_name"><br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name"><br><br>

        <label>Salary:</label>
        <input type="text" name="salary"><br><br>

        <input type="submit" value="Insert Data" name="insert">
        <input type="submit" value="Update Data" name="update">
        <input type="submit" value="Delete Data" name="delete">
        <input type="submit" value="Display Data" name="display">
    </form>
</div>
</body>
</html>
