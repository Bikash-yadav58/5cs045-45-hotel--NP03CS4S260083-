
<?php

require_once 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $hotel_name = trim($_POST['hotel_name']);
    $price = $_POST['price'];
    $city_id = $_POST['city_id'];

   
    $sql = "INSERT INTO exam_hotel
            (hotel_name, price, city_id)
            VALUES (:hotel_name, :price, :city_id)";

    
    $stmt = $pdo->prepare($sql);

    
    $stmt->execute([
        ':hotel_name' => $hotel_name,
        ':price' => $price,
        ':city_id' => $city_id
    ]);

    $message = "sucessfuly register!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 80%;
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

    <h2></h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <h1>Hotels</h1>

        <label>hotel_name:</label>
        <input type="text" name="hotel_name" required>
        <label>price:</label>
        <input type="number" name="age" required>
        <label>city_id:</label>
        <input type="number" name="city_id" required>
        <br><br>
        <button type="submit">submitted</button>

    </form>

</body>
</html>
