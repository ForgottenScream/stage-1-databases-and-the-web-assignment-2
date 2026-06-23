<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
    <title>Task 7</title>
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
if (isset($_GET['member_identifier']) && !empty($_GET['member_identifier'])) {
    $member_identifier = $_GET['member_identifier'];
    try {
        $dbhandle = new PDO('mysql:host=dragon.kent.ac.uk; dbname=comp3230', 'comp3230', 'pa33word');
        $dbhandle->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die('Error Connecting to Database: ' . $e->getMessage());
    }
    $sql = "SELECT m.name, m.age, l.address, s.title FROM seminar s JOIN member m ON s.memberId = m.memberId JOIN location l ON s.lid = l.lid WHERE m.memberId = :member_identifier";
    try {
        $query = $dbhandle->prepare($sql);
        $query->bindParam(':member_identifier', $member_identifier);
        $query->execute();
        $member_info = $query->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($member_info)) {
        	if(isset($_SESSION["visitor_name"])){
                	echo "<h1>Hello " . $_SESSION["visitor_name"] . ".<h1>";
        	}
            echo "<h2>Member Information</h2>";
            foreach ($member_info as $info) {
                echo "<h2>" . htmlspecialchars($info['name']) . "</h2>";
                echo "<p><strong>Age:</strong> " . htmlspecialchars($info['age']) . "</p>";
                echo "<p><strong>Location:</strong> " . htmlspecialchars($info['address']) . "</p>";
                echo "<p><strong>Seminar Title:</strong> " . htmlspecialchars($info['title']) . "</p>";
            }
        } else {
            echo "<p>No information found for the member.</p>";
        }
    } catch (PDOException $e) {
        echo "Query failed: " . $e->getMessage();
    }
    $dbhandle = null;
} else {
    echo "<h1>No member identifier provided.</h1>";
}
?>
<footer>
    Created by ForgottenScream
</footer>
</body>
</html>
