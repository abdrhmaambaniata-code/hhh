<?php
 // fake_login.php: TEST STAND-IN for the login page (replace with the real one).
 // The real login must do the same thing: write a cookie named "username".
 // Usage: fake_login.php?user=Ali      fake_login.php?logout=1
 // setcookie must run before any output, so this PHP block comes first (Fig. 19.18).

 $user = isset( $_GET["user"] ) ? $_GET["user"] : "";
 $message = "Nothing to do.";

 if ( isset( $_GET["logout"] ) )
 {
 setcookie( "username" ); // name only: the cookie is deleted (19.10.1)
 $message = "You are logged out.";
 } // end if
 elseif ( $user != "" )
 {
 require( "connect.php" );
 $safeuser = mysqli_real_escape_string( $database, $user );
 $result = mysqli_query( $database,
 "SELECT username FROM customers WHERE username = '$safeuser'" );

 if ( $result && ( $row = mysqli_fetch_row( $result ) ) )
 {
 setcookie( "username", $row[ 0 ] ); // session cookie: no expiry date
 $message = "Logged in as " . $row[ 0 ] . ".";
 } // end if
 else
 $message = "No such customer.";

 mysqli_close( $database );
 } // end elseif
?><!DOCTYPE html>
<!-- fake_login.php -->
<html>
 <head>
 <meta charset = "utf-8">
 <title>Login (test stand-in)</title>
 </head>
 <body>
 <p><?php print( htmlspecialchars( $message ) ) ?></p>
 <p><a href = "store.php">Go to the store</a></p>
 </body>
</html>
