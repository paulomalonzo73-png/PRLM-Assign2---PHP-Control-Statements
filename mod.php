<?php 
require "header.php"; 
require "candy_data.php";

$items = 3;
$cost = 5;
$subtotal = $cost * $items;
$tax = ($subtotal * 0.12);
$total = $subtotal + $tax;

$candy_name = "Giggle Rocks";
$price = 20;
$quantity = 2;
$total_price = $price * $quantity;
?>

<style>
@import url("https://fonts.googleapis.com/css?family=Poppins:400,600,700|Playfair+Display:900");

/* GLOBAL */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:"Poppins",sans-serif;
    background-color:#850825;
    background-image:url("../img/candy.png");
    background-size:220px auto;
    background-position:right top;
    background-repeat:repeat-y;
    color:#ffeceb;
    padding-bottom:150px;
    line-height:1.6;
}

/* TITLE */
h1{
    font-family:"Playfair Display",serif;
    color:#ffd27a;
    font-size:3rem;
    padding:30px 25px 10px;
    text-shadow:2px 2px 0 #6b071d;
}

/* SECTION TITLES */
h2{
    color:#ffbf5e;
    text-transform:uppercase;
    letter-spacing:3px;
    border-left:6px solid #ffbf5e;
    padding:10px 15px;
    margin-bottom:15px;
    font-size:1.35rem;
}

/* SUBHEADERS */
h3{
    color:#ffe7c4;
    margin-top:15px;
    padding-left:10px;
}

/* GENERAL CARD */
.section-box{
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(6px);
    padding:25px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,0.25);
    margin:25px 20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.25);
}

/* LISTS */
ul{
    padding:10px 35px;
}
li{
    padding:6px 0;
}

/* BEST SELLER GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:12px;
    padding:10px;
}

.item-card{
    background:rgba(255,255,255,0.2);
    padding:15px;
    border-radius:10px;
    text-align:center;
    font-weight:600;
    border:1px solid rgba(255,255,255,0.3);
    transition:0.3s;
}
.item-card:hover{
    transform:scale(1.06);
    background:rgba(255,255,255,0.32);
}

/* PRICES */
.price{
    color:#ffe1ab;
    font-weight:700;
}

/* HR */
hr{
    border:none;
    border-top:2px solid #ffffff33;
    margin:25px 0;
}
</style>

<h1>🍭 Welcome to the Candy Store</h1>

<!-- BEST SELLERS -->
<div class="section-box">
    <h2>Best Sellers</h2>
    <div class="grid">
        <?php foreach ($best_sellers as $name => $price): ?>
            <div class="item-card">
                <?= $name ?>  
                <div class="price">P<?= $price ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- CONTROL STATEMENTS -->
<div class="section-box">
<h2>Control Statements</h2>

<h3>1. If / Else</h3>
<?php 
echo ($total > 50)
    ? "<p>Your order qualifies for <strong>FREE small candy!</strong></p>"
    : "<p>Add more items to get a freebie.</p>";
?>

<h3>2. If – Elseif – Else</h3>
<?php
if ($total > 150) {
    echo "<p>You get a <strong>20% discount</strong>.</p>";
} elseif ($total > 80) {
    echo "<p>You get a <strong>10% discount</strong>.</p>";
} else {
    echo "<p>No discount for now.</p>";
}
?>

<h3>3. Switch (Candy Category)</h3>
<?php
$selected = "Giggle Rocks";

switch ($selected) {
    case "Giggle Rocks":
        echo "<p>Category: <strong>Sour Candy</strong></p>";
        break;
    case "Crack-Up Crystals":
        echo "<p>Category: <strong>Premium Candy</strong></p>";
        break;
    case "Ha-Ha Hard Candy":
        echo "<p>Category: <strong>Classic Hard Candy</strong></p>";
        break;
    default:
        echo "<p>Unknown candy type</p>";
}
?>

<h3>4. Match (Sweetness Level)</h3>
<?php
$sweetness = 3;

$result = match($sweetness) {
    1 => "Mild Sweet",
    2 => "Normal Sweetness",
    3 => "Super Sweet!",
    default => "Unknown Sweetness Level"
};

echo "<p>Sweetness Level: <strong>$result</strong></p>";
?>
</div>

<!-- LOOPS -->
<div class="section-box">
<h2>Loops</h2>

<h3>5. For Loop (Stock Batches)</h3>
<ul>
<?php for ($i = 1; $i <= 5; $i++): ?>
    <li>Stock batch #<?= $i ?> ready!</li>
<?php endfor; ?>
</ul>

<h3>6. While Loop (Countdown)</h3>
<?php
$count = 3;
while ($count > 0) {
    echo "<p>Sale starts in: $count</p>";
    $count--;
}
?>

<h3>7. Do...While Loop</h3>
<?php
$tries = 1;
do {
    echo "<p>Generating promo code attempt #$tries...</p>";
    $tries++;
} while ($tries <= 3);
?>
</div>

<!-- MODULE VALUES -->
<div class="section-box">
<h2>Module 1 Values</h2>
<p>Items: <?= $items ?></p>
<p>Cost per Item: P<?= $cost ?></p>
<p>Subtotal: P<?= $subtotal ?></p>
<p>Tax (12%): P<?= $tax ?></p>
<p><strong>Total: P<?= $total ?></strong></p>
</div>


<?php require "footer.php"; ?>
