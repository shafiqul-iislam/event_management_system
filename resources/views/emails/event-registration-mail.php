<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
</head>
<body>
    <h2>Hi <?php echo $mailData['user']->name; ?></h2>
    <p>You have successfully registered for the event: <?php echo $mailData['event']->title; ?></p>

    <p>Event Details:</p>
    <ul>
        <li>Event Date: 30th August 2025</li>
        <li>Location: <?php echo $mailData['event']->location; ?></li>
    </ul>
</body>
</html>