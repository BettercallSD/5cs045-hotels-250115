<?php
require __DIR__ . "/connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $hotel_name = trim($_POST["hotel_name"]?? "");
  $price = trim($_POST["price"]?? "");
  $city_id = trim($_POST["city_id"]);


}
$tables=$pdo->query("SELECT exam_hotels.hotel_name, exam_hotels.price, exam_cities.city_name FROM exam_hotels JOIN exam_cities ON exam_hotels.city_id=exam_cities.city_id")->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	 <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Hotels</h1>



<table id="hi">
	<a href="add.php">Add</a>
  <tr>
    <th>hotel_name</th>
    <th>price</th>
    <th>city_name</th>
  </tr>
  <?php foreach ($tables as $table) {?>
  <tr>
  	
  		 <td class="hello"><?=htmlspecialchars($table['hotel_name'])?></td><br>
    <td class="hello"><?=htmlspecialchars($table['price'])?></td>
    <td class="hello"><?=htmlspecialchars($table['city_name'])?></td>
  	<?php }?>
   
  </tr>
</table>

</body>
</html>