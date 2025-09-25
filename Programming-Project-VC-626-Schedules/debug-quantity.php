<?php
// Debug quantity field issue
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>POST Data Debug:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $quantity = $_POST['quantity'] ?? '';
    echo "<h3>Quantity Processing:</h3>";
    echo "Raw quantity: '" . $quantity . "'<br>";
    echo "Quantity length: " . strlen($quantity) . "<br>";
    echo "Is empty: " . (empty($quantity) ? 'YES' : 'NO') . "<br>";
    
    $quantity_text = trim($quantity);
    if (empty($quantity_text)) {
        $quantity_text = "1 unit";
    }
    
    echo "Final quantity_text: '" . $quantity_text . "'<br>";
    echo "Final length: " . strlen($quantity_text) . "<br>";
}
?>

<form method="POST">
    <label>Test Quantity:</label>
    <input type="text" name="quantity" value="100 PPE Equipment" required>
    <button type="submit">Test</button>
</form>