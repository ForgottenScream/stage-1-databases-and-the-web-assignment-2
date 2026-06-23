<?php
session_start();
try {
    $dbhandle = new PDO('mysql:host=dragon.kent.ac.uk; dbname=comp3230', 'comp3230', 'pa33word');
} catch (PDOException $e) {
    die('Error Connecting to Database: ' . $e->getMessage());
}
$sql = "SELECT memberid, name FROM member;";
$query = $dbhandle->prepare($sql);
$query->execute();
$members = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 6</title>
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
	    form {
	        background-color: #fff;
	        padding: 20px;
	        border-radius: 5px;
	        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
	    }
	    label {
	        display: block;
	        margin-bottom: 10px;
	        color: #333;
	    }
	    select {
	        width: 100%;
	        padding: 8px;
	        border: 1px solid #ddd;
	        border-radius: 5px;
	        box-sizing: border-box;
	    }
	    input[type="text"] {
	        width: 30%;
	        padding: 10px;
	        margin-top: 5px;
	        margin-bottom: 10px;
	        border-radius: 5px;
	        border: 1px solid #ccc;
	        transition: border-color 0.3s ease;
	    }
	    input[type="text"]:focus {
	        border-color: #666;
	        outline: none;
	    }
	    input[type="submit"] {
	        padding: 10px 20px;
	        background-color: #333;
	        color: #fff;
	        border: none;
	        border-radius: 5px;
	        cursor: pointer;
	        transition: background-color 0.3s ease;
	    }
	    input[type="submit"]:hover {
	        background-color: #555;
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
        if(isset($_SESSION["visitor_name"])){
                echo "<h1>Hello " . $_SESSION["visitor_name"] . ".<h1>";
        }
?>
<h2>Select a Member</h2>
<form action="task7.php" method="GET">
    <label for="member_identifier">Member:</label>
    <select name="member_identifier" id="member_identifier">
    <?php 
    foreach ($members as $member) {
        echo '<option value="' . $member['memberid'] . '">';
        echo $member['memberid'] . " " . $member['name'];
        echo '</option>';
    }
    ?>
    </select>
    <br><br>
    <input type="submit" value="Submit">
</form>
<footer>
    Created by ForgottenScream
</footer>
</body>
</html>
