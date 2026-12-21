<!DOCTYPE html>
<!-- store.php -->
<!-- TEST STAND-IN for the store page. Replace with the real store UI, but keep -->
<!-- the form contract: post to purchase.php, one field per product named qty_<id>, -->
<!-- and a submit button named "submit". -->
<html>
 <head>
 <meta charset = "utf-8">
 <title>Store</title>
 <style type = "text/css">
 body { font-family: sans-serif; background-color: lightyellow; }
 table { background-color: lightblue; border-collapse: collapse;
 border: 1px solid gray; }
 th, td { padding: 5px; border: 1px solid gray; }
 tr:first-child { background-color: lightgreen; }
 input[type = number] { width: 4em; }
 .error { color: red; }
 </style>
 </head>
 <body>
 <h1>Store</h1>
 <?php
 // who is logged in? the login page wrote the cookie "username"
 $username = isset( $_COOKIE["username"] ) ? $_COOKIE["username"] : "";

 if ( $username == "" )
 {
 print( "<p>You are not logged in.</p>
 <p><a href = 'fake_login.php?user=Ali'>Log in as Ali</a></p>
 <p><a href = 'fake_login.php?user=Sara'>Log in as Sara</a></p>
 </body></html>" );
 die();
 } // end if

 require( "connect.php" );

 $safeuser = mysqli_real_escape_string( $database, $username );
 $result = mysqli_query( $database,
 "SELECT credit_balance FROM customers WHERE username = '$safeuser'" );

 if ( !$result || !( $customer = mysqli_fetch_row( $result ) ) )
 die( "<p class = 'error'>Unknown customer.</p>
 <p><a href = 'fake_login.php?logout=1'>Log out</a></p></body></html>" );

 print( "<p>Logged in as <strong>" . htmlspecialchars( $username ) .
 "</strong>. Credit: <strong>" . number_format( (double) $customer[ 0 ], 2 ) .
 "</strong> (<a href = 'fake_login.php?logout=1'>log out</a>)</p>" );

 $result = mysqli_query( $database, "SELECT id, name, price FROM products" );

 print( "<form method = 'post' action = 'purchase.php'>
 <table>
 <tr><th>Product</th><th>Price</th><th>Quantity</th></tr>" );

 while ( $row = mysqli_fetch_row( $result ) )
 print( "<tr><td>" . htmlspecialchars( $row[ 1 ] ) . "</td><td>" .
 number_format( (double) $row[ 2 ], 2 ) . "</td>
 <td><input type = 'number' name = 'qty_" . $row[ 0 ] .
 "' min = '0' max = '999' value = '0'></td></tr>" );

 print( "</table>
 <p><input type = 'submit' name = 'submit' value = 'Buy'></p>
 </form>" );

 mysqli_close( $database );
 ?><!-- end PHP script -->
 </body>
</html>
