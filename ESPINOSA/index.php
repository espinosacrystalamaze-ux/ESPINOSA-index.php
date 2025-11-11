<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubble Sort with User Input</title>
</head>
<body>
    <h1>Bubble Sort with User Input</h1>

   
    <form method="post" action="">
        <label for="numbers">Enter numbers (comma separated): </label>
        <input type="text" name="numbers" id="numbers" required>
        <br><br>
        <label for="order">Choose sort order: </label>
        <select name="order" id="order">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
        </select>
        <br><br>
        <input type="submit" value="Sort">
    </form>

    <?php
   
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
       
        $numbers = array_map('intval', explode(',', $_POST['numbers']));
        $order = $_POST['order'];

       
        list($sortedArray, $swaps) = bubbleSort($numbers, $order);

       
        echo "<h2>Original Array:</h2>";
        echo "<p>" . implode(', ', $numbers) . "</p>";
        echo "<h2>Sorted Array ($order):</h2>";
        echo "<p>" . implode(', ', $sortedArray) . "</p>";
        echo "<h2>Total Swaps:</h2>";
        echo "<p>$swaps</p>";
    }

   
    function bubbleSort($arr, $order) {
        $n = count($arr);
        $swaps = 0;
        
        
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - 1 - $i; $j++) {
                
                if (($order == 'asc' && $arr[$j] > $arr[$j + 1]) || ($order == 'desc' && $arr[$j] < $arr[$j + 1])) {
                    
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                    $swaps++; 
                }
            }
        }

        return [$arr, $swaps]; 
    }
    ?>
</body>
</html>
