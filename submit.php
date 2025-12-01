<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Application Submitted Successfully!</h1>
</header>

<div class="container">
    <h2>Your Submitted Details</h2>

    <div class="output-box">
        <p><b>Name:</b> <?php echo $_POST['name']; ?></p>
        <p><b>Email:</b> <?php echo $_POST['email']; ?></p>
        <p><b>Phone:</b> <?php echo $_POST['phone']; ?></p>
        <p><b>Gender:</b> <?php echo $_POST['gender']; ?></p>
        <p><b>Address:</b> <?php echo nl2br($_POST['address']); ?></p>
    </div>
</div>

</body>
</html>
