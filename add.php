<?php
require __DIR__ . "/connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $hotel_name = trim($_POST["hotel_name"]?? "");
  $price = trim($_POST["price"]?? "");
  $city_id = ($_POST["city_id"]);

try {
  $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Execute with values
  $stmt->execute([$hotel_name, $price, $city_id]);
 header('Location: index.php');
  exit;
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form action="" method="post">
hotel_name: <input type="text" name="hotel_name"><br>
price: <input type="number" name="price"><br>
city_id: <input type="number" name="city_id"><br>
<input type="submit">
</form>
</body>
</html>