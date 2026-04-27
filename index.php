<?php
// Personal Information (Variables)
$name = "Joseph Pineda";
$age = 21;
$school = "Nueva Ecija University of Science and Technology";
$campus = "Sumacab Campus";
$course = "BSIT-3F";


$vlogTitle = "Untied Dog or Confined in a Cage";

$vlogDescription = "This blog discusses the idea of freedom versus restriction. 
It compares an untied dog that can move freely with a dog confined in a cage, 
highlighting how freedom allows growth, happiness, and choice, while confinement 
limits potential and expression.<br><br>

R.A. No. 9482 “Anti-Rabies Act of 2007” states that pet dogs are prohibited from 
scattering, and whoever violates this law will be fined in the amount of 500 pesos. 
R.A. No. 8485 “Animal Welfare Act of 1998” prohibits killing or torturing dogs 
without sufficient cause.<br><br>

As human beings, we need discipline in caring for animals. Let us tie them properly 
or not allow them to get out of our yard to avoid accidents and ensure safety for 
everyone.";


// Date
$date = date("F d, Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $vlogTitle; ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #1e293b;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #1e293b;
        }
        .info {
            margin-top: 20px;
            padding: 15px;
            background: #eef2ff;
            border-left: 5px solid #1e293b;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #1e293b;
            color: white;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<header>
    <h1><?php echo $vlogTitle; ?></h1>
    <p><?php echo "Posted on " . $date; // Concatenation ?></p>
</header>

<div class="container">
    <h2>Blog Description</h2>
    <p><?php echo $vlogDescription; ?></p>

    <div class="info">
        <h2>Author Information </h2>
        <p>
            <?php
            // Interpolation
            echo "My name is $name, $age years old. I am a student at $school – $campus, currently taking $course.";
            ?>
        </p>
    </div>
</div>

<footer>
    <p>
        <?php
        // Another example of concatenation
        echo "© " . date("Y") . " " . $name . " | Personal Blog Website";
        ?>
    </p>
</footer>

</body>
</html>