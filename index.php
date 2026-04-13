<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Records</title>

<style>
:root {
    --primary: #4f46e5;
    --danger: #ef4444;
    --bg: #f1f5f9;
    --text: #1e293b;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    margin: 0;
}

.container {
    max-width: 950px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

h1 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    color: var(--text);
}

/* FORM */
form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

input, select {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: 0.2s;
}

input:focus, select:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 2px rgba(79,70,229,0.15);
}

button {
    padding: 10px 18px;
    border-radius: 8px;
    border: none;
    background: var(--primary);
    color: white;
    cursor: pointer;
    font-weight: 500;
    transition: 0.2s;
}

button:hover {
    opacity: 0.9;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    padding: 12px;
    font-size: 13px;
    color: #64748b;
    border-bottom: 2px solid #e2e8f0;
}

td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
}

tr:hover {
    background: #f8fafc;
}

/* BADGE */
.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    background: #e0e7ff;
    color: var(--primary);
}

/* ACTIONS */
.actions a {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    text-decoration: none;
    margin-right: 5px;
}

.edit {
    background: #e0f2fe;
    color: #0284c7;
}

.delete {
    background: #fee2e2;
    color: var(--danger);
}
</style>
</head>

<body>

<div class="container">
    <h1>Student Records</h1>

    <!-- Form -->
    <form action="adddata.php" method="post">
        <input type="text" name="name" placeholder="Student Name" required>

        <select name="grade" required>
            <option value="">Grade</option>
            <option value="grade6">Grade 6</option>
            <option value="grade7">Grade 7</option>
            <option value="grade8">Grade 8</option>
            <option value="grade9">Grade 9</option>
            <option value="grade10">Grade 10</option>
        </select>

        <input type="number" name="marks" placeholder="Marks" required>

        <button type="submit">Add</button>
    </form>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Grade</th>
                <th>Marks</th>
                <th></th>
            </tr>
        </thead>
        <tbody>

        <?php 
            require_once "conn.php";
            $sql_query = "SELECT * FROM results";

            if ($result = $conn->query($sql_query)) {
                while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><span class="badge"><?php echo $row['class']; ?></span></td>
            <td><?php echo $row['marks']; ?></td>
            <td class="actions">
                <a class="edit" href="updatedata.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="delete" href="deletedata.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>

        <?php 
                }
            }
        ?>

        </tbody>
    </table>

</div>

</body>
</html>