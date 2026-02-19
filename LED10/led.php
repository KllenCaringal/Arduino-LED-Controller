<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>10 LED PATTERNS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
        }
        .container {
        display: flex;
        height: 97.5vh;
        border: 2px solid #ccc;
        border-radius: 10px;
        background: linear-gradient(to bottom, #0039a6, #318CE7, #6699CC);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden; /* To contain the shadow within the container */
        }
        .container h1 {
            color: white;
            font-size: 45px;
            text-align: center;
        }
        .led-control,
        .database-table {
            flex: 1;
            padding: 20px;
            box-sizing: border-box; /* Include padding in width calculation */
        }

        .led-control table,
        .database-table table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        .led-control table td,
        .database-table table td {
            padding: 18px;
            border: 2px solid #ccc;
        }

        .led-control .button {
            height: 125px;
            width: 100%;
            padding: 15px;
            font-size: 30px;
            background-color: #e6e6e6;
            border: 2px solid #ccc;
            border-radius: 10px;
            cursor: pointer;
        }

        .led-control .button:hover {
            background-color: #d9d9d9;
        }

        .led-control .button:active {
            background-color: #cccccc;
        }

        .database-table table th {
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            padding: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="led-control">
            <h1>LED Control Panel</h1>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                <table>
                    <tr>
                        <td><input type="submit" name="PATTERN1" value="Pattern 1" class="button"></td>
                        <td><input type="submit" name="PATTERN2" value="Pattern 2" class="button"></td>
                        <td><input type="submit" name="PATTERN3" value="Pattern 3" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="PATTERN4" value="Pattern 4" class="button"></td>
                        <td><input type="submit" name="PATTERN5" value="Pattern 5" class="button"></td>
                        <td><input type="submit" name="PATTERN6" value="Pattern 6" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="PATTERN7" value="Pattern 7" class="button"></td>
                        <td><input type="submit" name="PATTERN8" value="Pattern 8" class="button"></td>
                        <td><input type="submit" name="PATTERN9" value="Pattern 9" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="status" value="ON" class="button"></td>
                        <td><input type="submit" name="PATTERN10" value="Pattern 10" class="button"></td>
                        <td><input type="submit" name="status" value="OFF" class="button"></td>
                    </tr>
                </table>
            </form>
        </div>
        <div class="database-table">
            <h1>Database Table</h1>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Time</th>
                </tr>
                <!-- Here you can fetch and display database entries dynamically -->
                <?php
                
                $servername = "localhost";
                $username = "GroupTDC2";
                $password = "password123";
                $database = "ledcontrol2";
                $conn = new mysqli($servername, $username, $password, $database);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if(isset($_POST['PATTERN1'])) {
                        $pattern_name = "PATTERN1";
                    } elseif(isset($_POST['PATTERN2'])) {
                        $pattern_name = "PATTERN2";
                    } elseif(isset($_POST['PATTERN3'])) {
                        $pattern_name = "PATTERN3";
                    } elseif(isset($_POST['PATTERN4'])) {
                        $pattern_name = "PATTERN4";
                    } elseif(isset($_POST['PATTERN5'])) {
                        $pattern_name = "PATTERN5";
                    } elseif(isset($_POST['PATTERN6'])) {
                        $pattern_name = "PATTERN6";
                    } elseif(isset($_POST['PATTERN7'])) {
                        $pattern_name = "PATTERN7";
                    } elseif(isset($_POST['PATTERN8'])) {
                        $pattern_name = "PATTERN8";
                    } elseif(isset($_POST['PATTERN9'])) {
                        $pattern_name = "PATTERN9";
                    } elseif(isset($_POST['OFF'])) {
                        $pattern_name = "OFF";
                    } elseif(isset($_POST['PATTERN10'])) {
                        $pattern_name = "PATTERN10";
                    } elseif(isset($_POST['ON'])) {
                        $pattern_name = "ON";
                    }
                
                    // Add the status 'ON' to the database along with the pattern name
                    $sql = "INSERT INTO control2_tbl (name, status) VALUES ('$pattern_name', 'ON')";
                
                    if ($conn->query($sql) === TRUE) {
                        echo "New record created successfully";
                    } else {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }
                }
                
                $sql = "SELECT * FROM control2_tbl";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr><td>".$row["id"]."</td><td>".$row["name"]."</td><td>".$row["status"]."</td><td>".$row["created_at"]."</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>0 results</td></tr>";
                }
                $conn->close();
                
                
                ?>
            </table>
        </div>
    </div>
</body>
</html>