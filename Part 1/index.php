<?php
// 1. The code starts by declaring a variable to hold the visitor's username. It is called $username because a variable name should always start with a dollar symbol, followed by the name that describes the type of data it holds.
$username = 'Stephen Cortez';

// 2. A variable called $pagbati is declared to hold a greeting for the visitor. This issues the string operator to join the string Hello, and the name of the visitor.
$pagbati = 'Hello ' . $username;

// 3. A variable called $offer is created to hold the details of an item is on special offer. Its value is an array with four elements.
// ● The item of offer
// ● the quantity they must purchase
// ● The normal price per pack (without discount)
// ● The discounted price per pack
// The first element, which describes the item on offer, uses a string data type. the other values are integers.
$offer = [
    'Candy Cone',//item name 0
    5, //quan 1
    20,//price 2
    13, //discounted 3
];

// 4. A variable called $reg_price is created its value is the cost of the items without discount. This is calculated by multiplying two of the values stored in the array: the quantity and the price.
$reg_price = $offer[1] * $offer[2];

// 5. A variable called $offer_price is created. It's value is the cost of the items with the discount applied. This is calculated by multiplying the quantity and the discounted price that were stored in the array.
$offer_price = $offer[1] * $offer[3];

// 6. A variable called $saving is created to hold the total saving for the customer. This is calculated by subtracting the value stored in the $offer_price variable (created in Step 5) from the value stored in $usual_price (created in Step 4).
$saving = $reg_price - $offer_price;
?>

<!-- The second half of the page will create the HTML that is sent back to the browser. It starts with the HTML DOCTYPE declaration (as usual). PHP is only used to write out values that were stored in variables in the previous steps: -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Home</title>
</head>
<body>
     <main>
        <h1>The Cone Store</h1>
        <!-- 7. The greeting, which is the word Hello followed by the visitor's name, is written out to the page using the shorthand for the echo command. -->
        <h2><?= $pagbati ?></h2>
        
        <!-- 8. The total saving, which is stored in the $saving variable (created in Step 6) is shown as a circle. CSS is used to place this circle in the top right corner of the browser window. -->
        <div class="saving">
            <p>Save $<?= $saving ?></p>
        </div>
        
        <!-- 9. A paragraph explains the details of the offer. It shows the quantity of product the visitor has to buy, and the name of the product. -->
        <p>Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer[2] ?></p>
        <img src="img/CandyCone.jpg" alt="Candy cone">
        
        <!-- 10. This is followed by the discounted price stored in $offer_price and the casual price in $casual_price. -->
        <p>DISCOUNTED price $<?= $offer_price ?> <br> USUAL price $<?= $reg_price ?></p>
    </main>
</body>
</html>
