<?php
// 1. Variables and Data Types
$internName = "Naila";
$internRole = "Software Developer";
$durationWeeks = 6;
$isExcited = true;

// 2. Arrays (Associative)
$skills = [
    "Frontend" => ["HTML", "CSS", "React"],
    "Backend" => ["PHP", "Laravel"],
    "Database" => "MySQL"
];

// 3. Functions
function checkEligibility($weeks) {
    if ($weeks >= 4) {
        return "Eligible for completion certificate.";
    } else {
        return "Internship duration is too short.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 2 - PHP Basics</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); max-width: 600px; }
        h1 { color: #333; }
        .highlight { color: #0066cc; font-weight: bold; }
        .list-item { margin: 5px 0; }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to PHP Basics 🐘</h1>
    
    <!-- Outputting Variables -->
    <p>Hello, my name is <span class="highlight"><?php echo $internName; ?></span>.</p>
    <p>I am working as a <span class="highlight"><?php echo $internRole; ?></span> intern for <?php echo $durationWeeks; ?> weeks.</p>
    
    <!-- Outputting Function Result -->
    <p><strong>Status:</strong> <?php echo checkEligibility($durationWeeks); ?></p>

    <hr>

    <h3>My Backend Skills (Using Foreach Loop):</h3>
    <ul>
        <?php
            // 4. Loops (Foreach)
            foreach ($skills["Backend"] as $skill) {
                echo "<li class='list-item'>" . $skill . "</li>";
            }
        ?>
    </ul>

    <h3>Counting to 5 (Using For Loop):</h3>
    <p>
        <?php
            for ($i = 1; $i <= 5; $i++) {
                echo $i . " ";
            }
        ?>
    </p>

</div>

</body>
</html>
