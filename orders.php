<!DOCTYPE html>
<html>
<head>
<title>repair-line.ru</title>
<meta charset="utf-8" />
<!--
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@200..900&family=Marck+Script&family=Raleway:ital,wght@0,100..900;1,100..900&family=Zen+Maru+Gothic&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/m1.css?v=1.0" /> -->

</head>
<body>

<style media="screen">
body {font-family: 'Chiron GoRound TC';}
body, .tb1, .td1 {font-family: 'Chiron GoRound TC';}



#customers {
   font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
   border-collapse: collapse;
   width: 100%;
 }

 #customers td, #customers th {
   border: 1px solid #ddd;
   padding: 8px;
 }

 #customers tr:nth-child(even){background-color: #f2f2f2;}

 #customers tr:hover {background-color: #ddd;}

 #customers th {
   padding-top: 12px;
   padding-bottom: 12px;
   text-align: left;
   background-color: #4CAF50;
   color: white;
 }
</style>
<h2>Список заявок</h2>







<script type="text/javascript">


</script>

<?php
// Подключение к DB
$myuser = 'dontstopme'; // пользователь
$mypassword = 'i39fwK285fdg'; // пароль
$mydb = 'orderdb'; // название бд
$myhost = 'localhost'; // хост
$mycharset = 'utf8'; // кодировка
$conn = new PDO("mysql:host=$myhost;dbname=$mydb;cahrset=$mycharset", $myuser, $mypassword);

$sql = "SELECT * FROM ord ORDER BY `id` DESC";
if($result = $conn->query($sql)){
    $rowsCount = $result->num_rows; // количество полученных строк
    echo "<p class='p1'>Получено объектов: $rowsCount</p>";
    echo "<table id='customers'  class='tb1'><tr><th>Id</th><th>Имя</th><th>Телефон</th><th>Data</th><th>Time</th></tr>";
    foreach($result as $row){
        echo "<tr>";
            echo "<td class='td1'>" . $row["id"] . "</td>";
            echo "<td class='td1'>" . $row["name"] . "</td>";
            echo "<td class='td1'>" . $row["phone"] . "</td>";
            // echo "<td class='td1'>" . $row["form"] . "</td>";
            // echo "<td class='td1'>" . $row["town"] . "</td>";
            echo "<td class='td1'>" . $row["data"] . "</td>";
            echo "<td class='td1'>" . $row["time"] . "</td>";
            // echo "<td class='td1'>" . $row["email"] . "</td>";
            // echo "<td class='td1'>" . $row["page"] . "</td>";
            // echo "<td class='td1'>" . $row["ym_uid"] . "</td>";
            // echo "<td class='td1'>" . $row["ym_d"] . "</td>";
            // echo "<td class='td1'>" . $row["ym_isad"] . "</td>";
            // echo "<td class='td1'>" . $row["ym_visorc"] . "</td>";
            // echo "<td class='td1'>" . $row["ga_ga"] . "</td>";
            // echo "<td class='td1'>" . $row["ga_2"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    $result->free();
} else{
    echo "Ошибка: " . $conn->error;
}
$conn->close();
?>
</body>
</html>
