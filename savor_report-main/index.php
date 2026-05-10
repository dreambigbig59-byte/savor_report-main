<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Savor Foods - Daily Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-secondary text-white">

    <div class="container">
        <h2 class="text-center mb-4">Savor Foods: End-of-Day Sales Report</h2>
        
        <table class="table table-dark table-striped table-hover shadow">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Quantity Sold</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // 1. Associative Array banana (Keys are item names, Values are numbers)
                $dailySales = [
                    "Chicken Pulao" => 450, 
                    "Zinger Burger" => 200, 
                    "Fries" => 150
                ];

                // 2. Foreach loop: Ye har item ke liye aik Table Row (tr) banaye ga
                foreach ($dailySales as $item => $quantity) {
                    echo "<tr>";
                    echo "<td>" . $item . "</td>";     // $item Key hai (e.g. Chicken Pulao)
                    echo "<td>" . $quantity . "</td>"; // $quantity Value hai (e.g. 450)
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>