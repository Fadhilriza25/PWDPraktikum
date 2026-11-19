<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p><b>No 1</b></p>
    <?php
    for ($i=1 ; $i<=10 ; $i++){
        if ($i % 2 ==0){
            echo "$i ";
        }
    }
    ?>


    <br>
    <p><b>No 2</b></p>
    <table border="1">
    <tr>
        <th>Bilangan</th>

        <?php
        for ($j = 1; $j <= 10; $j++) {
            echo "<th>$j</th>";
        }
        ?>
    </tr>

    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<tr>";

        echo "<th>$i</th>";

        for ($j = 1; $j <= 10; $j++) {
            $hasil = $i * $j;

            echo "<td>$hasil</td>";
        }

        echo "</tr>";
    }
    ?>

</table>
</body>
</html>