<?php
// Dynamic Variables
$studentName = "Your Full Name";
$programme = "Bachelor of Science in Information Technology";
$institution = "National Institute of Public Administration (NIPA)";
$currentDate = date("l, F j, Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Student Profile Portal</h1>
        <p>BSC 209 Web Technology - Unit 1 Practical Task</p>
    </header>

    <nav>
        <a href="index.php">Home Profile</a>
        <a href="about.php"> Web Architecture & Concepts</a>
    </nav>

    <main>
        <h2>Welcome to My Student Page</h2>
        <div class="architecture-card">
            <p><strong>Name:</strong> <?php echo $studentName; ?></p>
            <p><strong>Programme:</strong> <?php echo $programme; ?></p>
            <p><strong>Institution:</strong> <?php echo $institution; ?></p>
            <p><strong>Current Session Date:</strong> <?php echo $currentDate; ?></p>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> <?php echo $studentName; ?>. All rights reserved.</p>
    </footer>

</body>
</html>