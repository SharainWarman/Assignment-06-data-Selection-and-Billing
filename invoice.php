<!DOCTYPE html>
<html>
<head>
    <title>Internet Usage Invoice</title>
    <style>
        table { border-collapse: collapse; width: 60%; }
        table, th, td { border: 1px solid black; padding: 8px; }
        th { background-color: #eee; }
        .b { font-weight: bold; }
    </style>
</head>
<body>

<?php


$name = $_POST['name'];
$acc = $_POST['acc'];
$type = $_POST['type'];
$package = $_POST['package'];
$extra = $_POST['extra'];


switch($package)
{
    case "Basic": $monthly = 760; break;
    case "Web Lite": $monthly = 1520; break;
    case "Any Blast": $monthly = 2340; break;
    case "Family Plan": $monthly = 3790; break;
}


$remaining = $extra;
$extraCharge = 0;

if($remaining > 0){
    $gb = min($remaining,4);
    $extraCharge += $gb * 100;
    $remaining -= $gb;
}

if($remaining > 0){
    $gb = min($remaining,15);
    $extraCharge += $gb * 85;
    $remaining -= $gb;
}

if($remaining > 0){
    $gb = min($remaining,30);
    $extraCharge += $gb * 75;
    $remaining -= $gb;
}

if($remaining > 0){
    $extraCharge += $remaining * 60;
}


$fiberRental = 0;
if($type == "Fiber"){
    $fiberRental = 760;
}

$total = $monthly + $extraCharge + $fiberRental;

?>

<h2>Internet Usage Bill of Account Number <?php echo $acc; ?></h2>

<p class="b">Customer Name: <?php echo $name; ?> </p>
<p class="b">Internet Package: <?php echo $package; ?> </p>

<table>
<tr>
    <th>Description</th>
    <th>Units</th>
    <th>Amount (Rs.)</th>
</tr>

<?php if($type == "Fiber"){ ?>
<tr>
    <td>Rental : Fiber</td>
    <td>-</td>
    <td><?php echo $fiberRental; ?></td>
</tr>
<?php } ?>

<tr>
    <td>Monthly Rental</td>
    <td>-</td>
    <td><?php echo $monthly; ?></td>
</tr>

<tr>
    <td>Extra GB Used</td>
    <td><?php echo $extra; ?></td>
    <td><?php echo $extraCharge; ?></td>
</tr>

<tr>
    <th>Total</th>
    <th>-</th>
    <th><?php echo $total; ?></th>
</tr>

</table>

</body>
</html>
