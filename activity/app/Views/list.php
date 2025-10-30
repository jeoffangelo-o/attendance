<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Student</title>
</head>
<body>
    <h1>List of Student</h1>

    <form action="/record" method="post">

        <table border='1'>
            <tr>
                <th>FullName</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach($record as $r): ?>
                <tr>
                    <td><?= $r['lastname'] . ', ' . $r['firstname'] . ' ' . $r['middlename']  ?></td>
                    <td>
                        <select name="status[<?= $r['id'] ?>]" id="">
                            <option value="Present" <?= ($r['status'] == 'Present') ? 'selected' : '' ?>>Present</option>
                            <option value="Absent" <?= ($r['status'] == 'Absent') ? 'selected' : '' ?>>Absent</option>
                        </select>
                    </td>

                    <td>
                        <a href="<?= base_url('/edit/'.$r['id']) ?>">Edit</a>
                        <a href="<?= base_url('/delete/'.$r['id']) ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <input type="submit" value="Record Attendance">
    </form>

    <br><br>

    <a href="/report">Generate Report</a>
    <a href="/add">Add Student</a>
</body>
</html>