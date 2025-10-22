<?php
require_once 'db.php';
$result = $conn->query("SELECT * FROM rooms");
if ($result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {
        echo $r['room_no'] . " - " . $r['fees'] . "<br>";
    }
} else {
    echo "No data found";
}
?>
