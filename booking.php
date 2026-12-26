<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "@sumayya1A"; // Change this to your database password
$dbname = "sampledb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Set parameters from form data
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    // Prepare and bind parameters
    $stmt = $conn->prepare("INSERT INTO passenger_details (name, mobile, email) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sss", $name, $mobile, $email);

    // Execute statement
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    echo "New record inserted successfully";

    // Close statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-image: url('background.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Flight Details</h2>
        <form id="bookingForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="flightName">Flight Name:</label>
            <select id="flightName" name="flightName" required>
                <option value="Qatar">Qatar</option>
                <option value="Air India">Air India</option>
                <option value="Emirates">Emirates</option>
                <option value="Indigo">Indigo</option>
                <option value="SpiceJet">SpiceJet</option>
                <option value="Lufthansa">Lufthansa</option>
                <option value="British">British</option>
            </select><br><br>
            <label for="from">Flying from:</label>
            <select id="from" name="from" required>
                <option value="Hyderabad">Hyderabad</option>
                <option value="Vizag">Vizag</option>
                <option value="Bengaluru">Bengaluru</option>
                <option value="Chennai">Chennai</option>
                <option value="Singapore">Singapore</option>
                <option value="Kolkata">Kolkata</option>
            </select>
            <label for="to">Flying to:</label>
            <select id="to" name="to" required>
                <option value="Mumbai">Mumbai</option>
                <option value="New Delhi">New Delhi</option>
                <option value="Riyadh">Riyadh</option>
                <option value="America">America</option>
                <option value="New York">New York</option>
                <option value="London">London</option>
                <option value="Dubai">Dubai</option>
                <option value="Goa">Goa</option>
                <option value="Bangkok">Bangkok</option>
            </select><br><br>
            <label for="departure">Departure:</label>
            <input type="date" id="departure" name="departure" required>
            <label for="return">Return:</label>
            <input type="date" id="return" name="return" required><br><br>
            <label for="class">Choose Cabin Class:</label>
            <select id="class" name="class" required>
                <option value="economy">Economy</option>
                <option value="premium_economy">Premium Economy</option>
                <option value="business">Business</option>
            </select><br><br>
            <label for="adults">Adults:</label>
            <input type="number" id="adults" name="adults" min="0" required><br><br>
            <label for="children">Children:</label>
            <input type="number" id="children" name="children" min="0" required><br><br>
            <button type="submit">Book Seat</button>
        </form>
    </div>
</body>
</html>
