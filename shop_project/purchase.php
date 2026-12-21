<!DOCTYPE html>
<!-- purchase.php -->
<!-- Calculates the invoice and deducts it from the customer's credit. -->
<html>
 <head>
 <meta charset = "utf-8">
 <title>Purchase</title>
 <style type = "text/css">
 body { font-family: sans-serif; background-color: lightyellow; }
 table { background-color: lightblue; border-collapse: collapse;
 border: 1px solid gray; }
 th, td { padding: 5px; border: 1px solid gray; }
 tr:nth-child(even) { background-color: white; }
 tr:first-child { background-color: lightgreen; }
 p { margin: 4px 0; }
 .error { color: red; }
 </style>
 </head>
 <body>
 <?php
 /*
 INTEGRATION CONTRACT: what the other members' files must provide
 - login page : writes a cookie named "username" with setcookie (Fig. 19.18)
 - store page : a post form to purchase.php with one number field per
 product named qty_<product id> (for example qty_3)
 and a submit button named "submit"
 - database : connect.php gives an open connection in $database;
 tables customers( id, username, credit_balance )
 and products( id, name, price )
 */

 // 1. who is buying? the login page wrote the cookie "username"
 $username = isset( $_COOKIE["username"] ) ? $_COOKIE["username"] : "";

 if ( $username == "" )
 die( "<p class = 'error'>Please log in first.</p>
 <p><a href = 'store.php'>Go to the store</a></p></body></html>" );

 // the store form must have been submitted (as with form.php, Fig. 19.14)
 if ( !isset( $_POST["submit"] ) )
 die( "<p class = 'error'>Please place your order from the store page.</p>
 <p><a href = 'store.php'>Go to the store</a></p></body></html>" );

 // 2. connect to the database
 require( "connect.php" );

 // 3. find the customer and read the credit balance
 // (escape the text that goes into SQL, as in 19.11)
 $safeuser = mysqli_real_escape_string( $database, $username );
 $query = "SELECT id, credit_balance FROM customers " .
 "WHERE username = '$safeuser'";

 if ( !( $result = mysqli_query( $database, $query ) ) )
 {
 print( "<p>Could not execute query!</p>" );
 die( mysqli_error( $database ) . "</body></html>" );
 } // end if

 if ( !( $customer = mysqli_fetch_row( $result ) ) )
 die( "<p class = 'error'>Unknown customer. Please log in again.</p>
 <p><a href = 'store.php'>Go to the store</a></p></body></html>" );

 $customerid = (integer) $customer[ 0 ];
 $balance = (double) $customer[ 1 ];

 // 4. build the invoice: for every product, price x quantity
 // the prices come from the database, never from the browser
 $query = "SELECT id, name, price FROM products";

 if ( !( $result = mysqli_query( $database, $query ) ) )
 {
 print( "<p>Could not execute query!</p>" );
 die( mysqli_error( $database ) . "</body></html>" );
 } // end if

 $total = 0.0;
 $rows = ""; // the invoice rows, as HTML
 $iserror = false;

 while ( $row = mysqli_fetch_row( $result ) )
 {
 $field = "qty_" . $row[ 0 ]; // name of this product's form field
 $qty = isset( $_POST[ $field ] ) ? trim( $_POST[ $field ] ) : "0";

 if ( $qty == "" )
 $qty = "0";

 // a whole number of one to three digits only
 if ( !preg_match( "/^[0-9]{1,3}$/", $qty ) )
 {
 $iserror = true;
 print( "<p class = 'error'>Invalid quantity for " .
 htmlspecialchars( $row[ 1 ] ) . ": use a whole number from 0 to 999.</p>" );
 } // end if
 else
 {
 $qty = (integer) $qty;

 if ( $qty > 0 )
 {
 $price = (double) $row[ 2 ];
 $linetotal = round( $price * $qty, 2 );
 $total = $total + $linetotal;

 $rows = $rows . "<tr><td>" . htmlspecialchars( $row[ 1 ] ) .
 "</td><td>" . number_format( $price, 2 ) . "</td><td>$qty</td><td>" .
 number_format( $linetotal, 2 ) . "</td></tr>";
 } // end if
 } // end else
 } // end while

 $total = round( $total, 2 );

 if ( $iserror )
 die( "<p><a href = 'store.php'>Back to the store</a></p></body></html>" );

 if ( $total <= 0 )
 die( "<p class = 'error'>You did not choose any product.</p>
 <p><a href = 'store.php'>Back to the store</a></p></body></html>" );

 // 5. is there enough credit?
 if ( $balance < $total )
 {
 print( "<p class = 'error'>Not enough credit. Nothing was charged.</p>
 <p>Invoice total: " . number_format( $total, 2 ) . "</p>
 <p>Your credit: " . number_format( $balance, 2 ) . "</p>
 <p>You need " . number_format( $total - $balance, 2 ) . " more.</p>
 <p><a href = 'store.php'>Back to the store</a></p></body></html>" );
 die(); // finish the page, as in Fig. 19.14
 } // end if

 // 6. deduct the invoice (UPDATE)
 // the WHERE part checks the credit again, so the check and the deduction
 // happen in ONE statement and the credit can never go below zero
 $amount = number_format( $total, 2, ".", "" ); // 54.25 (a dot, no thousands comma)
 $query = "UPDATE customers SET credit_balance = credit_balance - $amount " .
 "WHERE id = $customerid AND credit_balance >= $amount";

 if ( !mysqli_query( $database, $query ) )
 {
 print( "<p>Could not execute query!</p>" );
 die( mysqli_error( $database ) . "</body></html>" );
 } // end if

 if ( mysqli_affected_rows( $database ) != 1 )
 die( "<p class = 'error'>The payment could not be completed. Nothing was charged.</p>
 <p><a href = 'store.php'>Back to the store</a></p></body></html>" );

 $newbalance = round( $balance - $total, 2 );
 mysqli_close( $database );
 ?><!-- end PHP script -->
 <h1>Thank you, <?php print( htmlspecialchars( $username ) ) ?>!</h1>
 <table>
 <caption>Your invoice</caption>
 <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
 <?php print( $rows ) ?>
 <tr><th colspan = "3">Total</th>
 <th><?php print( number_format( $total, 2 ) ) ?></th></tr>
 </table>
 <p>Credit before the purchase: <?php print( number_format( $balance, 2 ) ) ?></p>
 <p>Credit after the purchase:
 <strong><?php print( number_format( $newbalance, 2 ) ) ?></strong></p>
 <p><a href = "store.php">Back to the store</a></p>
 </body>
</html>
