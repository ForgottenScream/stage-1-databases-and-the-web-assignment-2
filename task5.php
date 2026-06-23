<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
    <title>Task 5</title>
    <style>
	    body {
	        font-family: Arial, sans-serif;
	        background-color: #f4f4f4;
	        margin: 0;
	        padding: 20px;
	        color: #333;
	    }
	    h2, h1 {
	        color: #333;
	    }
	    p {
	        margin: 0;
	    }
	    table {
	        border-collapse: collapse;
	        width: auto;
	        margin: auto;
	        background-color: #fff;
	        border: 1px solid #ddd;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
	    }
	    th, td {
	        border: 1px solid #dddddd;
	        text-align: left;
	        padding: 8px;
	    }
	    th {
	        background-color: #f2f2f2;
	    }
	    .container {
	        background-color: #fff;
	        padding: 20px;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
	        transition: background-color 0.3s ease;
	    }
	    .container:hover {
	        background-color: #f9f9f9;
	    }
	    li {
        	background-color: #fff;
	        padding: 10px;
	        margin-bottom: 10px;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
	        transition: background-color 0.3s ease;
	    }
	    li:hover {
	        background-color: #f9f9f9;
	    }
	footer {
            background-color: #f4f4f4;
            color: #333;
            padding: 10px 20px;
            text-align: center;
            position: absolute;
            bottom: 0;
            width: auto;
            left: 20px;
            right: 20px;
        }

     </style>
  </head>
<body>
<?php
try {
    $dbhandle = new PDO('mysql:host=dragon.kent.ac.uk; dbname=comp3230', 'comp3230', 'pa33word');
} catch (PDOException $e) {
    die('Error Connecting to Database: ' . $e->getMessage());
}
$sql = "SELECT COUNT(s.lid) AS 'Num_Seminars', l.locationName FROM seminar s JOIN location l ON s.lid = l.lid GROUP BY s.lid";
$query = $dbhandle->prepare($sql);
if ($query->execute() === FALSE) {
    die('Error Running Query: ' . implode($query->errorInfo(), ' '));
}
$results = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
        if(isset($_SESSION["visitor_name"])){
                echo "<h1>Hello " . $_SESSION["visitor_name"] . ".<h1>";
        }
?>
<h2>Seminar Counts by Location</h2>
<table>
    <tr>
        <?php
        foreach ($results[0] as $key => $value) {
            echo "<th>" . htmlspecialchars($key) . "</th>";
        }
        ?>
    </tr>
    <?php
    foreach ($results as $row) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    ?>
</table>
<footer>
	Created by ForgottenScream
</footer>
</body>
</html>
