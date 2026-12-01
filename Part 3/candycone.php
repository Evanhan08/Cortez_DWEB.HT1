<?php

// 1. A variable called $user holds the user's name.
$user = 'John Cortez';

// 2. The $greet variable is initialized; it stores the message Hello which can be shown to anyone.
$greet = 'Hello ';

// 3. The condition of an if statement checks if the $user variable has a value.
if ($user){
    // 4. If it does, the value in $greet is updated to hold a personal message using the visitor's name.
    $greet .= $user;
}

// 5. The name of the product is stored in $product.
$product = 'Candy Cone';

// 6. The cost for one pack of it is stored in $cost.
$cost = 20;

// 7. A for loop creates an array to hold the prices of multiple packs of the product. The counter represents the number of packs of your product. In the parenthesis the:
    // ● Counter is set to 1 (representing 1 pack of your product)
    // ● Condition checks if the counter is less than or equal to 10 (representing 10 packs of product)
    // ● The counter increments each time the loop runs.
    for ($i = 1; $i <= 10 ; $i++){
    
        // Inside the loop:
        // 8. The $subtotal variable holds the price of an individual pack of your product multiplied by the counter (which represents the current number of packs).
        $subtotal = $cost * $i;

        // 9. The $discount variable holds the discount when buying this number of packs of product. It is calculated by dividing the cost by 100, then multiplying that figure by the number if the counter multiplied by 4.
        $discount = ($cost / 100) * ( $i * 4);

        // 10. The $totals variable holds an array; the key is the current value in the counter (representing the number of packs) and the value is the price for this number of packs of your product minus the discount.
        $total[$i] = $subtotal - $discount;

        // 11. The for loop is closed.
    }
?>

<!-- In the part of the page that generates the HTML that is sent back to the browser: -->
<!-- 12. The header for the page is included using the require keyword because it is needed in order for the rest on the page to display correctly. (You may header.php file from your practice activity previously but you will modify the contents to match to your ideal site created here). -->
<?php require 'includes/header.php' ?>

<main>
    <!-- 13. The greeting is written into the page. -->
    <h2><?= $greet ?></h2>

    <!-- 14. The name of the product is written into the page. -->
    <p><?= $product ?></p>

    <!-- 15. An HTML table is created, and column headings are added to the first row of the table. -->
    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
        <!-- 16. A foreach loop is used to display the data that was stored in the array that was created in Steps 7-11. A new row of data is added to the table for each element in that array. In the parentheses, the:
            ● Array to use is stored in a variable called $totals
            ● Key is stored in a variable called $quantity
            ● Value is stored in a variable called $price -->
            <!-- 17. The key for this element of the array is written out (this is the number of packs of your product). -->
        <?php foreach($total as $quantity => $price){ ?>
            <tr>
                <!-- 18. The text pack is written out. the condition of a ternary operator then checks if the value in $quantity is 1. If it is, nothing is added. If it is any value other than 1, an s is added (so it reads packs rather than the singular pack). -->
                <td><?= $quantity ?> pack<?= ($quantity == 1) ? '' : 's' ?></td>
                <!-- 19. The price for this quantity of your product (with the discount) is handed out. -->
                <td>$<?= $price ?></td>
            </tr>
            <!-- 20. The foreach loop is closed. -->
            <?php } ?>
    </table>
</main>

<!-- 21. The footer for the page is included using the include keyword (You may use your modified footer.php file from your practice activity previously adding Created by: YourFirstName Lastname). -->
<?php include 'includes/footer.php' ?>