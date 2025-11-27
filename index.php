<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пошук студентів</title>
</head>
<body>
<h1>Пошук студентів у базі</h1>

<form method="get">
    <label>Прізвище (частина):
        <input type="text" name="last_name">
    </label>
    <br><br>
    <label>Група:
        <input type="text" name="student_group">
    </label>
    <br><br>
    <label>Мова програмування (частина):
        <input type="text" name="prog_lang">
    </label>
    <br><br>
    <input type="submit" value="Шукати">
</form>

<hr>

<?php
if (!empty($_GET)) {
    $last_name     = $_GET['last_name'] ?? '';
    $student_group = $_GET['student_group'] ?? '';
    $prog_lang     = $_GET['prog_lang'] ?? '';

    $sql = "SELECT * FROM students WHERE 1=1";
    $params = [];
    $types  = "";

    if ($last_name !== "") {
        $sql .= " AND last_name LIKE ?";
        $params[] = "%".$last_name."%";
        $types .= "s";
    }

    if ($student_group !== "") {
        $sql .= " AND student_group = ?";
        $params[] = $student_group;
        $types .= "s";
    }

    if ($prog_lang !== "") {
        $sql .= " AND programming_languages LIKE ?";
        $params[] = "%".$prog_lang."%";
        $types .= "s";
    }

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Результати запиту:</h2>";

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>
                <tr>
                    <th>ID</th>
                    <th>Ім'я</th>
                    <th>Прізвище</th>
                    <th>Група</th>
                    <th>Хобі</th>
                    <th>Мови програмування</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['first_name']}</td>
                <td>{$row['last_name']}</td>
                <td>{$row['student_group']}</td>
                <td>{$row['hobby']}</td>
                <td>{$row['programming_languages']}</td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Нічого не знайдено.</p>";
    }

    $stmt->close();
}

$conn->close();
?>

</body>
</html>
