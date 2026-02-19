<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>10 LED PATTERNS</title>

</head>
<body>
    <div class="container">
        <div class="led-control">
            <h1>LED Control Panel</h1>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                <table>
                    <tr>
                        <td><input type="submit" name="PATTERN1" value="PATTERN1" class="button"></td>
                        <td><input type="submit" name="PATTERN2" value="PATTERN2" class="button"></td>
                        <td><input type="submit" name="PATTERN3" value="PATTERN3" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="PATTERN4" value="PATTERN4" class="button"></td>
                        <td><input type="submit" name="PATTERN5" value="PATTERN5" class="button"></td>
                        <td><input type="submit" name="PATTERN6" value="PATTERN6" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="PATTERN7" value="PATTERN7" class="button"></td>
                        <td><input type="submit" name="PATTERN8" value="PATTERN8" class="button"></td>
                        <td><input type="submit" name="PATTERN9" value="PATTERN9" class="button"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="ON" value="ON" class="button"></td>
                        <td><input type="submit" name="PATTERN10" value="PATTERN10" class="button"></td>
                        <td><input type="submit" name="OFF" value="ON/OFF" class="button"></td>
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
                    <th>Time</th>
                </tr>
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

                    $sql = "INSERT INTO control2_tbl (name) VALUES ('$pattern_name')";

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
                        echo "<tr><td>".$row["id"]."</td><td>".$row["name"]."</td><td>".$row["created_at"]."</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>0 results</td></tr>";
                }
                $conn->close();
                ?>
            </table>
        </div>
    </div>
</body>
</html>
