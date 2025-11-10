<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exploring WordPress Customization</title>
</head>
<body>

    <h1>Exploring WordPress Customization</h1>

    <p>Coleby Ludwig</p>

    <p><?php echo date("F j, Y"); ?></p>

    <?php
        $theme = "WordPress Custom Theme"; 
        $num_plugins = 5; 
        $is_active = true;

        function customizationSummary($themeName, $pluginCount) {
            return "The theme '$themeName' currently uses $pluginCount plugins.";
        }

        echo "<h2>" . customizationSummary($theme, $num_plugins) . "</h2>";

        echo "<p>JavaScript runs in the browser, while PHP runs on the server. Together, they make websites dynamic and interactive.</p>";
    ?>

</body>
</html>
