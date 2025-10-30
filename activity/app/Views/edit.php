<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    <form action="<?= base_url('/update/'.$s['id']) ?>" method="post">
        <input type="hidden" name="">
        <label for="">FirstName</label>
        <input type="text" name="firstname" id="" value="<?= $s['firstname']?>" >
        <label for="">MiddleName</label>
        <input type="text" name="middlename" id="" value="<?= $s['middlename']?>" >
        <label for="">LastName</label>
        <input type="text" name="lastname" id="" value="<?= $s['lastname']?>" >
        <input type="submit" value="Edit">
    </form>

    <br><br>
    <a href="/list">Go to List</a>
</body>
</html>