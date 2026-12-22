<?php
$conn = mysqli_connect("localhost", "root", "", "blog");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM idstudents");

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    foreach (['id','name','email','phone','course'] as $col) {
        echo "<td>" . htmlspecialchars($row[$col]) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>