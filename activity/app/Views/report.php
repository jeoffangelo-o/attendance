<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
</head>
<body>
    <h1>Report</h1>

    <form action="/report" method="get">
        <label for="">Date</label>
        <input type="date" name="date" id="">
        <input type="submit" value="Generate">
    </form>

    <h3><?= isset($_GET['date']) ? $_GET['date'] : 'Choose Date Above' ?></h3>

    <table border='1'>
        <tr>
            <th>FullName</th>
            <th>Status</th>
        </tr>

        <?php foreach($reports as $r): ?>
            <tr>
                 <td><?= $r['lastname'] . ', ' . $r['firstname'] . ' ' . $r['middlename']  ?></td>
                 <td><?= $r['status'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
        
    <br><br>
    <a href="/list">Assign Attendance</a>
</body>
</html>