<!DOCTYPE html>
<html>
<head>
    <title>Internet Usage Form</title>
</head>
<body>

<h2>Internet Usage Billing</h2>

<form method="post" action="invoice.php">

    Client Name:
    <input type="text" name="name" required>
    <br><br>

    Account Number:
    <input type="text" name="acc" required>
    <br><br>

    Type:
    <input type="radio" name="type" value="4G" required> 4G
    <input type="radio" name="type" value="Fiber"> Fiber
    <br><br>

    Internet Package:
    <select name="package">
        <option value="Basic">Basic</option>
        <option value="Web Lite">Web Lite</option>
        <option value="Any Blast">Any Blast</option>
        <option value="Family Plan">Family Plan</option>
    </select>
    <br><br>

    Extra GB Used:
    <input type="number" name="extra" min="0" required>
    <br><br>

    <input type="submit" value="Calculate">

</form>

</body>
</html>
