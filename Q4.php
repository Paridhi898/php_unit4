<?php
// Initialize variables
$size = $crust = "";
$toppings = [];

$sizeErr = $toppingErr = "";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Size validation
    if (empty($_POST["size"])) {
        $sizeErr = "Please select a pizza size.";
    } else {
        $size = $_POST["size"];
    }

    // Toppings validation
    if (empty($_POST["toppings"])) {
        $toppingErr = "Please select at least one topping.";
    } else {
        $toppings = $_POST["toppings"];
    }

    // Crust (optional)
    $crust = $_POST["crust"] ?? "";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pizza Order Form</title>
</head>
<body>

<h2>Pizza Order Form</h2>

<form method="post">

    <!-- Size -->
    <h3>Size</h3>
    <input type="radio" name="size" value="Small"
        <?php if ($size == "Small") echo "checked"; ?>> Small
    <input type="radio" name="size" value="Medium"
        <?php if ($size == "Medium") echo "checked"; ?>> Medium
    <input type="radio" name="size" value="Large"
        <?php if ($size == "Large") echo "checked"; ?>> Large
    <br><span style="color:red;"><?php echo $sizeErr; ?></span>

    <!-- Toppings -->
    <h3>Toppings</h3>
    <input type="checkbox" name="toppings[]" value="Cheese"
        <?php if (in_array("Cheese", $toppings)) echo "checked"; ?>> Cheese
    <input type="checkbox" name="toppings[]" value="Mushroom"
        <?php if (in_array("Mushroom", $toppings)) echo "checked"; ?>> Mushroom
    <input type="checkbox" name="toppings[]" value="Onion"
        <?php if (in_array("Onion", $toppings)) echo "checked"; ?>> Onion
    <input type="checkbox" name="toppings[]" value="Olive"
        <?php if (in_array("Olive", $toppings)) echo "checked"; ?>> Olive
    <br><span style="color:red;"><?php echo $toppingErr; ?></span>

    <!-- Crust -->
    <h3>Crust Type</h3>
    <select name="crust">
        <option value="">Select Crust</option>
        <option value="Thin" <?php if ($crust == "Thin") echo "selected"; ?>>Thin</option>
        <option value="Regular" <?php if ($crust == "Regular") echo "selected"; ?>>Regular</option>
        <option value="Thick" <?php if ($crust == "Thick") echo "selected"; ?>>Thick</option>
    </select>

    <br><br>
    <input type="submit" value="Order Pizza">

</form>

<?php
// Display order if no errors
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($sizeErr) && empty($toppingErr)) {
    echo "<h3>Order Summary</h3>";
    echo "Size: $size <br>";
    echo "Toppings: " . implode(", ", $toppings) . "<br>";
    echo "Crust: $crust";
}
?>

</body>
</html>
