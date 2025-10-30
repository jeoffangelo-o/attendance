<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>

    <form action="/store" method="post">
        <label for="">FirstName</label>
        <input type="text" name="firstname" id="">
        <label for="">MiddleName</label>
        <input type="text" name="middlename" id="">
        <label for="">LastName</label>
        <input type="text" name="lastname" id="">
        <input type="submit" value="Add">
    </form>

    <br><br>
    <a href="/list">Go to List</a>
</body>
</html>