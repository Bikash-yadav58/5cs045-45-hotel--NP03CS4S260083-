
<?php

require_once 'connect.php';


$sql = "SELECT * FROM exam_hotel";


$stmt = $pdo->prepare($sql);

$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>hotel_name</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Student Records</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>hotel_name</th>
            <th>price</th>
            <th>city_id</th>
           
        </tr>

        <?php foreach ($students as $student): ?>

            <tr>
                <td><?php echo htmlspecialchars($student['hotel_name']); ?></td>

                <td><?php echo htmlspecialchars($student['price']); ?></td>

                <td><?php echo htmlspecialchars($student['city_id']); ?></td>

                
            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
