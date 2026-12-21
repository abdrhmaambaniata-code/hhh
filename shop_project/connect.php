<?php
 // connect.php: STAND-IN for the database member's connection file.
 // After this file runs, $database is an open connection to shop_test.
 // Same steps as Fig. 19.16: connect, then choose the database, die() on failure.
 // (mysqli_* functions are the modern twins of the mysql_* functions in the slides.)

 mysqli_report( MYSQLI_REPORT_OFF ); // return false on errors, so the if ( ! ... ) die() checks work

 if ( !( $database = mysqli_connect( "localhost", "root", "" ) ) )
 die( "<p>Could not connect to database</p></body></html>" );

 if ( !mysqli_select_db( $database, "shop_test" ) )
 die( "<p>Could not open shop_test database</p></body></html>" );
?>
