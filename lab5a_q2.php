<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q2</title>
</head>
<body>
    <?php
        $students = [
            [
                'name' => 'Alice',
                'program' => 'BIP',
                'age' => 21
            ],
            [
                'name' => 'Bob',
                'program' => 'BIS',
                'age' => 20
            ],
            [
                'name' => 'Raju',
                'program' => 'BIT',
                'age' => 22
            ]
        ];
    ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Name</th>
            <th>Program</th>
            <th>Age</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['program']; ?></td>
            <td><?php echo $student['age']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
```[cite: 2]

Lepas simpan, buka `http://localhost/lab_5a/lab5a_q2.php` di pelayar[cite: 2].

---

### Kod untuk `lab5a_q3.php`
```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        function calculateArea($width, $height) {
            return $width * $height;
        }

        $width = 4;
        $height = 2;
        $area = calculateArea($width, $height);
    ?>
    <h3>The area of a rectangle with a width of <?php echo $width; ?> and <?php echo $height; ?> is <?php echo $area; ?></h3>
</body>
</html>
```[cite: 2]

Lepas simpan, buka `http://localhost/lab_5a/lab5a_q3.php` di pelayar[cite: 2].

---

Bila `lab5a_q1.php`, `lab5a_q2.php`, dan `lab5a_q3.php` semua dah keluar output di pelayar, boleh terus ke push ke GitHub, buat PDF Lab #5a, atau mula setup database `Lab_5b` untuk Lab #5b[cite: 1, 2].