<?php
$conn = new mysqli("localhost", "root", "", "motion_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM motion_data ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Motion Detection Dashboard</title>
    <meta http-equiv="refresh" content="5">

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            text-align: center;
        }

        h1 {
            margin-top: 20px;
            color: #38bdf8;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 85%;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #334155;
        }

        th {
            background: #1e293b;
        }

        tr:hover {
            background: #1e293b;
        }

        .yes {
            color: #22c55e;
            font-weight: bold;
        }

        .no {
            color: #ef4444;
            font-weight: bold;
        }

        .card {
            background: #1e293b;
            padding: 20px;
            margin: 20px auto;
            width: 350px;
            border-radius: 10px;
        }

        .distance {
            color: #38bdf8;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h1>🚨 Motion Detection System</h1>

<div class="card">
    <h2>Latest Status</h2>
    <?php
    $latest = $conn->query("SELECT * FROM motion_data ORDER BY id DESC LIMIT 1")->fetch_assoc();

    if ($latest) {
        $status = $latest['motion_detected'];
        $distance = $latest['distance'];

        echo "<p class='".strtolower($status)."'>$status</p>";
        echo "<p class='distance'>Distance: $distance cm</p>";
    }
    ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Motion</th>
        <th>Distance (cm)</th>
        <th>Timestamp</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>

        <td class="<?= strtolower($row['motion_detected']) ?>">
            <?= $row['motion_detected'] ?>
        </td>

        <td class="distance">
            <?= $row['distance'] ?> cm
        </td>

        <td>
            <?= $row['timestamp'] ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>