<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Selection</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .heading {
            text-align: left;
            padding-right: 20px;
        }
	.container {
	    text-align: center;
	    padding: 10px;
	    background-color: #fff;
	    color: #ffff;
	    outline: 1px solid black;
	    border-radius: 5px;
	    cursor: pointer;
	}

	.container a {
	    display: block;
	    margin-bottom: 10px;
	    padding: 10px;
	    color: #333;
	    font-weight: bold;
	}

	.container a:hover {
	    background-color: #f;
	    outline: 1px solid black;
	    border-radius: 5px;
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
    if (empty($_GET["entered_name"])) {
        echo "Please go back and enter a name.";
    }
    else {$_SESSION["visitor_name"] = $_GET["entered_name"];
    }
    ?>
    <div class="heading">
        <h1>Hello <?php echo $_SESSION['visitor_name']; ?>.</h1>
    </div>
    <div class="container">
	<br><a href="task4.php">Task 4</a>
        <a href="task5.php">Task 5</a>
        <a href="task6.php">Task 6</a>
    </div>
  <footer>
    Created by ForgottenScream
  </footer>
</body>
</html>
