<?php
$serviceSlug = isset($_GET['service']) ? htmlspecialchars($_GET['service'], ENT_QUOTES, 'UTF-8') : 'general';
$serviceTitle = ucwords(str_replace('-', ' ', $serviceSlug));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book Appointment — Whisker Play</title>
</head>

<body>
    <main style="max-width: 640px; margin: 60px auto; padding: 24px; font-family: sans-serif;">
        <h1>Book an Appointment</h1>
        <p>Selected Service: <strong>
                <?php echo $serviceTitle; ?>
            </strong></p>
        <p><a href="index.php#about">&larr; Back to About</a></p>
    </main>
</body>

</html>