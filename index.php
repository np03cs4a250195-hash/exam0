<?php
require 'connect.php';

if (isset($_POST['add'])) {


    $bus_name = $_POST['bus_name'];
    $seats = $_POST['seats'];
        $city_id = $_POST['city_id'];




    $sql = "UPDATE bus
            SET bus_name = :bus_name,
                seats = :seats
            WHERE city_id = :id";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':busName' => $bus_name,
        ':seats' => $seats,
        ':id' => $id
    ]);


    header("Location: index.php");
    exit(); 
}

    $stmt = $pdo->prepare($query);

$stmt->execute([':id' => $id]);


$city_name = $stmt->fetch();
?>


<h2>Edit city_name</h2>


<form method="POST">


    <label>city_name:</label>
    <input type="text" name="city name"
           value="<?= htmlspecialchars($city_name['cityName']) ?>" required>


    <label>city_id:</label>
    <input type="text" name="city_id"
           value="<?= htmlspecialchars($movie['city_id']) ?>" required>


    <button type="submit" name="updatecity_name">Update city_name</button>


</form>
php
<?php
require 'connect.php';


if (isset($_POST['deletecity_name'])) {


    $cityID = $_POST['city_id'];



    $sql = "DELETE FROM ratings WHERE city_ID = :city_id";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':city_id' => $city_id
    ]);


    
    $sql = "DELETE FROM exam_cities WHERE city_id = :city_id";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':city_id' => $city_id
    ]);


    header("Location: index.php");
    exit();
}
?>



