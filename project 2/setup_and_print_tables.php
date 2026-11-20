<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Moving On Up - Database Setup & Printout</title>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 20px;
  }
  h2 {
    text-align: center;
    color: #2b3990;
    margin-top: 40px;
  }
</style>
</head>
<body>
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Database connection
$servername = "sql1.njit.edu";
$username   = "ad2587";
$password   = "ZHpswv%G>FZ1|9bOL_=C";
$dbname     = "ad2587";

$con = mysqli_connect($servername, $username, $password, $dbname);
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

// 2. Drop existing tables if they exist
mysqli_query($con, "DROP TABLE IF EXISTS ClientSpecialInstructions");
mysqli_query($con, "DROP TABLE IF EXISTS ClientMovingInformation");
mysqli_query($con, "DROP TABLE IF EXISTS ClientPersonalInformation");
mysqli_query($con, "DROP TABLE IF EXISTS Clients");
mysqli_query($con, "DROP TABLE IF EXISTS MovingRepresentatives");

// ==============================
// TABLE 1: MovingRepresentatives 
// ==============================
$createRep = "CREATE TABLE MovingRepresentatives (
    RepID INT PRIMARY KEY,
    RepFirstName VARCHAR(50) NOT NULL,
    RepLastName VARCHAR(50) NOT NULL,
    RepPassword VARCHAR(20) NOT NULL,
    RepPhone VARCHAR(30) NOT NULL,
    RepEmail VARCHAR(100) NOT NULL
)";
mysqli_query($con, $createRep);

$insertRep = "INSERT INTO MovingRepresentatives (RepID, RepFirstName, RepLastName, RepPassword, RepPhone, RepEmail) VALUES
(1001, 'Steve', 'Jobs', '\$A1b2c', '201-555-0101 ext 101', 'steve.jobs@apple.com'),
(1002, 'Mete', 'Han', '#Z9y8x', '201 555 0102 ext 102', 'mete.han@turk.com'),
(2587, 'Alperen', 'Dikici', '@Pass1', '201-444-5555 ext 999', 'ad2587@njit.edu'),
(1003, 'Atilla', 'Turk', '!T800m', '973-555-1234 ext 204', 'atilla@turk.com'),
(1004, 'Bruce', 'Wayne', '\$Bat7k', '609-555-9876 ext 007', 'bruce@wayne.com'),
(1005, 'Muhammad', 'Ali', '&Wom3a', '212 555 4321 ext 505', 'mali@boxing.com'),
(1006, 'Malcolm', 'X', '*Sup1s', '212-555-7788 ext 111', 'malcolmx@history.com'),
(1007, 'Abraham', 'Lincoln', '%Fst9p', '555-123-4567 ext 333', 'alincoln@central.edu'),
(1008, 'Elon', 'Musk', '#Grn4l', '312-555-8899 ext 777', 'elon.musk@spacex.com'),
(1009, 'LeBron', 'James', '!Sea2q', '732 555 6677 ext 404', 'lebron.james@nba.com')";
mysqli_query($con, $insertRep);

$printRep = mysqli_query($con, "SELECT * FROM MovingRepresentatives");
echo "<h2>1. MovingRepresentatives Table</h2>";
echo "<table align='center' border='2px' style='width: 1200px; line-height:35px; text-align:center;'>
<tr>
<th>RepID</th>
<th>RepFirstName</th>
<th>RepLastName</th>
<th>RepPassword</th>
<th>RepPhone</th>
<th>RepEmail</th>
</tr>";
while ($row = mysqli_fetch_array($printRep)) {
    echo "<tr>";
    echo "<td>" . $row['RepID'] . "</td>";
    echo "<td>" . $row['RepFirstName'] . "</td>";
    echo "<td>" . $row['RepLastName'] . "</td>";
    echo "<td>" . $row['RepPassword'] . "</td>";
    echo "<td>" . $row['RepPhone'] . "</td>";
    echo "<td>" . $row['RepEmail'] . "</td>";
    echo "</tr>";
}
echo "</table>";


// =================
// TABLE 2: Clients 
// =================
$createClients = "CREATE TABLE Clients (
    ClientID INT PRIMARY KEY,
    ClientFirstName VARCHAR(50) NOT NULL,
    ClientLastName VARCHAR(50) NOT NULL,
    RepID INT NOT NULL,
    FOREIGN KEY (RepID) REFERENCES MovingRepresentatives(RepID)
)";
mysqli_query($con, $createClients);

$insertClients = "INSERT INTO Clients (ClientID, ClientFirstName, ClientLastName, RepID) VALUES
(2001, 'John', 'Smith', 1001),
(2002, 'Bilge', 'Kagan', 1002),
(2003, 'Emre', 'Yilmaz', 2587),
(2004, 'Bumin', 'Kagan', 1003),
(2005, 'Clark', 'Kent', 1004),
(2006, 'Joe', 'Frazier', 1005),
(2007, 'Rosa', 'Parks', 1006),
(2008, 'George', 'Washington', 1007),
(2009, 'Nikola', 'Tesla', 1008),
(2010, 'Kobe', 'Bryant', 1009)";
mysqli_query($con, $insertClients);

$printClients = mysqli_query($con, "SELECT * FROM Clients");
echo "<h2>2. Clients Table</h2>";
echo "<table align='center' border='2px' style='width: 900px; line-height:35px; text-align:center;'>
<tr>
<th>ClientID</th>
<th>ClientFirstName</th>
<th>ClientLastName</th>
<th>RepID</th>
</tr>";
while ($row = mysqli_fetch_array($printClients)) {
    echo "<tr>";
    echo "<td>" . $row['ClientID'] . "</td>";
    echo "<td>" . $row['ClientFirstName'] . "</td>";
    echo "<td>" . $row['ClientLastName'] . "</td>";
    echo "<td>" . $row['RepID'] . "</td>";
    echo "</tr>";
}
echo "</table>";


// ===================================
// TABLE 3: ClientPersonalInformation 
// ===================================
$createPersonal = "CREATE TABLE ClientPersonalInformation (
    ClientID INT PRIMARY KEY,
    ClientStreetNumber VARCHAR(20) NOT NULL,
    ClientStreetName VARCHAR(100) NOT NULL,
    ClientCity VARCHAR(50) NOT NULL,
    ClientState VARCHAR(30) NOT NULL,
    ClientZipCode VARCHAR(15) NOT NULL,
    ClientPhone VARCHAR(30) NOT NULL,
    FOREIGN KEY (ClientID) REFERENCES Clients(ClientID) ON DELETE CASCADE
)";
mysqli_query($con, $createPersonal);

$insertPersonal = "INSERT INTO ClientPersonalInformation (ClientID, ClientStreetNumber, ClientStreetName, ClientCity, ClientState, ClientZipCode, ClientPhone) VALUES
(2001, '1313', 'Mockingbird Lane', 'Livingston', 'NJ', '07039', '201-111-2222'),
(2002, '1040', 'Orhun Avenue', 'Newark', 'NJ', '07102', '973-222-3333'),
(2003, '131', 'Summit Street', 'Hackensack', 'NJ', '07601', '201-333-4444'),
(2004, '450', 'Steppe Road', 'Clifton', 'NJ', '07011', '973-444-5555'),
(2005, '344', 'Clinton Street', 'Metropolis', 'NY', '10001', '212-555-6666'),
(2006, '789', 'Ring Boulevard', 'Philadelphia', 'PA', '19104', '215-666-7777'),
(2007, '512', 'Freedom Way', 'Detroit', 'MI', '48201', '313-777-8888'),
(2008, '1600', 'Pennsylvania Ave', 'Alexandria', 'VA', '22301', '703-888-9999'),
(2009, '88', 'Wardenclyffe Drive', 'Shoreham', 'NY', '11786', '631-999-0000'),
(2010, '24', 'Mamba Plaza', 'Los Angeles', 'CA', '90015', '213-123-4567')";
mysqli_query($con, $insertPersonal);

$printPersonal = mysqli_query($con, "SELECT * FROM ClientPersonalInformation");
echo "<h2>3. ClientPersonalInformation Table</h2>";
echo "<table align='center' border='2px' style='width: 1200px; line-height:35px; text-align:center;'>
<tr>
<th>ClientID</th>
<th>ClientStreetNumber</th>
<th>ClientStreetName</th>
<th>ClientCity</th>
<th>ClientState</th>
<th>ClientZipCode</th>
<th>ClientPhone</th>
</tr>";
while ($row = mysqli_fetch_array($printPersonal)) {
    echo "<tr>";
    echo "<td>" . $row['ClientID'] . "</td>";
    echo "<td>" . $row['ClientStreetNumber'] . "</td>";
    echo "<td>" . $row['ClientStreetName'] . "</td>";
    echo "<td>" . $row['ClientCity'] . "</td>";
    echo "<td>" . $row['ClientState'] . "</td>";
    echo "<td>" . $row['ClientZipCode'] . "</td>";
    echo "<td>" . $row['ClientPhone'] . "</td>";
    echo "</tr>";
}
echo "</table>";


// =================================
// TABLE 4: ClientMovingInformation 
// =================================
$createMoving = "CREATE TABLE ClientMovingInformation (
    MovingID INT PRIMARY KEY,
    ClientID INT NOT NULL,
    RepID INT NOT NULL,
    MoveToStreetNumber VARCHAR(20) NOT NULL,
    MoveToStreetName VARCHAR(100) NOT NULL,
    MoveToCity VARCHAR(50) NOT NULL,
    MoveToState VARCHAR(30) NOT NULL,
    MoveToZipCode VARCHAR(15) NOT NULL,
    MovingDate VARCHAR(30) NOT NULL,
    TotalWeight INT NOT NULL,
    MilesForMove INT NOT NULL,
    TotalCost DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (ClientID) REFERENCES Clients(ClientID) ON DELETE CASCADE,
    FOREIGN KEY (RepID) REFERENCES MovingRepresentatives(RepID) ON DELETE CASCADE
)";
mysqli_query($con, $createMoving);

$insertMoving = "INSERT INTO ClientMovingInformation (MovingID, ClientID, RepID, MoveToStreetNumber, MoveToStreetName, MoveToCity, MoveToState, MoveToZipCode, MovingDate, TotalWeight, MilesForMove, TotalCost) VALUES
(5001, 2001, 1001, '910', 'Amsterdam Avenue', 'New York', 'NY', '10025', '10/01/26', 2500, 35, 3500.00),
(5002, 2002, 1002, '220', 'Central Park West', 'New York', 'NY', '10024', '10/05/26', 3200, 40, 4100.00),
(5003, 2003, 2587, '323', 'Martin Luther King Blvd', 'Newark', 'NJ', '07102', '11/15/26', 1800, 15, 2200.00),
(5004, 2004, 1003, '742', 'Evergreen Terrace', 'Paramus', 'NJ', '07652', '11/20/26', 4000, 20, 4800.00),
(5005, 2005, 1004, '1007', 'Mountain Drive', 'Gotham', 'NJ', '07030', '12/01/26', 5500, 50, 6500.00),
(5006, 2006, 1005, '15', 'Champion Lane', 'Cherry Hill', 'NJ', '08002', '12/10/26', 2900, 30, 3300.00),
(5007, 2007, 1006, '404', 'Rosa Boulevard', 'Montclair', 'NJ', '07042', '12/15/26', 2100, 25, 2750.00),
(5008, 2008, 1007, '301', 'Mount Vernon Hwy', 'Arlington', 'VA', '22201', '01/10/27', 6000, 15, 7200.00),
(5009, 2009, 1008, '1', 'Rocket Road', 'Austin', 'TX', '78701', '01/20/27', 4500, 1500, 9500.00),
(5010, 2010, 1009, '8', 'Legends Court', 'Irvine', 'CA', '92618', '02/01/27', 3800, 45, 5100.00)";
mysqli_query($con, $insertMoving);

$printMoving = mysqli_query($con, "SELECT * FROM ClientMovingInformation");
echo "<h2>4. ClientMovingInformation Table</h2>";
echo "<table align='center' border='2px' style='width: 1450px; line-height:35px; text-align:center;'>
<tr>
<th>MovingID</th>
<th>ClientID</th>
<th>RepID</th>
<th>MoveToStreetNumber</th>
<th>MoveToStreetName</th>
<th>MoveToCity</th>
<th>MoveToState</th>
<th>MoveToZipCode</th>
<th>MovingDate</th>
<th>TotalWeight</th>
<th>MilesForMove</th>
<th>TotalCost</th>
</tr>";
while ($row = mysqli_fetch_array($printMoving)) {
    echo "<tr>";
    echo "<td>" . $row['MovingID'] . "</td>";
    echo "<td>" . $row['ClientID'] . "</td>";
    echo "<td>" . $row['RepID'] . "</td>";
    echo "<td>" . $row['MoveToStreetNumber'] . "</td>";
    echo "<td>" . $row['MoveToStreetName'] . "</td>";
    echo "<td>" . $row['MoveToCity'] . "</td>";
    echo "<td>" . $row['MoveToState'] . "</td>";
    echo "<td>" . $row['MoveToZipCode'] . "</td>";
    echo "<td>" . $row['MovingDate'] . "</td>";
    echo "<td>" . $row['TotalWeight'] . "</td>";
    echo "<td>" . $row['MilesForMove'] . "</td>";
    echo "<td>" . $row['TotalCost'] . "</td>";
    echo "</tr>";
}
echo "</table>";


// ===================================
// TABLE 5: ClientSpecialInstructions 
// ===================================
$createSpecial = "CREATE TABLE ClientSpecialInstructions (
    MovingID INT PRIMARY KEY,
    ClientID INT NOT NULL,
    RepID INT NOT NULL,
    PackingSpecifications VARCHAR(255) NOT NULL,
    FOREIGN KEY (MovingID) REFERENCES ClientMovingInformation(MovingID) ON DELETE CASCADE,
    FOREIGN KEY (ClientID) REFERENCES Clients(ClientID) ON DELETE CASCADE,
    FOREIGN KEY (RepID) REFERENCES MovingRepresentatives(RepID) ON DELETE CASCADE
)";
mysqli_query($con, $createSpecial);

$insertSpecial = "INSERT INTO ClientSpecialInstructions (MovingID, ClientID, RepID, PackingSpecifications) VALUES
(5001, 2001, 1001, 'Need extra bubble wrap and boxes'),
(5002, 2002, 1002, 'Fragile antique items require wooden crates'),
(5003, 2003, 2587, 'Use padded blankets for computer monitors and desk'),
(5004, 2004, 1003, 'Heavy furniture on second floor needs hoist'),
(5005, 2005, 1004, 'Handle glass display cases with extreme care'),
(5006, 2006, 1005, 'Pack gym equipment separately in reinforced boxes'),
(5007, 2007, 1006, 'Place living room boxes near the front entrance'),
(5008, 2008, 1007, 'Wrap oil paintings in acid-free paper and bubble wrap'),
(5009, 2009, 1008, 'Anti-static packaging required for lab equipment'),
(5010, 2010, 1009, 'Wardrobe boxes needed for suits and jerseys')";
mysqli_query($con, $insertSpecial);

$printSpecial = mysqli_query($con, "SELECT * FROM ClientSpecialInstructions");
echo "<h2>5. ClientSpecialInstructions Table</h2>";
echo "<table align='center' border='2px' style='width: 1100px; line-height:35px; text-align:center;'>
<tr>
<th>MovingID</th>
<th>ClientID</th>
<th>RepID</th>
<th>PackingSpecifications</th>
</tr>";
while ($row = mysqli_fetch_array($printSpecial)) {
    echo "<tr>";
    echo "<td>" . $row['MovingID'] . "</td>";
    echo "<td>" . $row['ClientID'] . "</td>";
    echo "<td>" . $row['RepID'] . "</td>";
    echo "<td>" . $row['PackingSpecifications'] . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);
?>
</body>
</html>