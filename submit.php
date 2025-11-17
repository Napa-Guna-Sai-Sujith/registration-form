<!DOCTYPE html>
<html>
<head>
    <title>Submitted Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-bg"></div>

<div class="container">
    <h2>Registration Successful</h2>

    <p><b>Full Name:</b> <?php echo $_POST['fullname']; ?></p>
    <p><b>Email:</b> <?php echo $_POST['email']; ?></p>
    <p><b>Phone:</b> <?php echo $_POST['phone']; ?></p>
    <p><b>Gender:</b> <?php echo $_POST['gender']; ?></p>
    <p><b>Address:</b> <?php echo nl2br($_POST['address']); ?></p>
</div>

</body>
</html>
