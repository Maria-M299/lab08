<!DOCTYPE html>
<html lang="en">
    <?php include 'header.inc'; ?>
<body>
    <h1>Login</h1>
    <form action="process.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"><br>

        <input type="hidden" name = "token" value = "abc123">
        <input type="submit" value="login">
    </form>
    <?php include 'footer.inc'; ?>
</body>
</html>