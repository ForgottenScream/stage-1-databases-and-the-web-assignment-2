<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 4</title>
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
	    .container {
	        background-color: #fff;
	        padding: 20px;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
	    }
	    li {
	        background-color: #fff;
	        padding: 10px;
	        margin-bottom: 10px;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
    $sql = "SELECT m.name, s.title, s.seminarDate FROM seminar s JOIN member m ON s.memberId = m.memberId WHERE seminarDate > '2024-02-10' ORDER BY seminarDate ASC;";
    $query = $dbhandle->prepare($sql);
    if ($query->execute() === FALSE) {
        die('Error Running Query: ' . implode($query->errorInfo(), ' '));
    }
    $results = $query->fetchAll();
?>
<?php
	if(isset($_SESSION["visitor_name"])){
		echo "<h1>Hello " . $_SESSION["visitor_name"] . ".<h1>";
	}
?>
<h2>Details of all members</h2>
<ul>
    <?php
    foreach ($results as $row) {
        echo "\t<li>".$row['name']." - ".$row['title']." (".$row['seminarDate'].")</li>\n";
    }
    ?>
</ul>
<footer>
    Created by ForgottenScream
</footer>
</body>
</html>
