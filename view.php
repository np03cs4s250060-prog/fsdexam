
<?php
include "db.php";

$sql = "SELECT * FROM gym_db ORDER BY registered_at DESC 
        LIMIT 10";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<header>
    <h1>Latest Registrations</h1>
</header>

<main>
<table border="1" cellpadding="10">
    <tr>
        <th>Full name</th>
        <th>Email</th>
        <th>Membership plan</th>
        <th>Duration</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row["full_name"]; ?></td>
        <td><?php echo $row["email"]; ?></td>
        <td><?php echo $row["Membership plan"]; ?></td>
 		<td><?php echo date("d-m-Y", strtotime($row["duration_time"])); ?></td>
    </tr>
    <?php } ?>
</table>
</main>

<footer>
    <p>&copy; 2026 Event Registration System</p>
</footer>
</body>
</html>


