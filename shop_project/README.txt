HOW TO RUN (XAMPP)
1. Copy this folder to  C:\xampp\htdocs\shop_project
2. Start Apache and MySQL in the XAMPP control panel.
3. phpMyAdmin -> Import -> setup.sql -> Go   (re-import any time to reset the credit)
4. Open http://localhost/shop_project/store.php and click "Log in as Ali".

TESTS
- Not logged in, open purchase.php directly        -> "Please log in first"
- Ali (100.00): 2 x Laptop bag + 1 x Notebook      -> total 54.25, credit after 45.75
- Ali again: 3 x Headphones (120.00)               -> "Not enough credit", nothing charged
- Sara (5.00): 1 x Headphones                      -> needs 35.00 more
- All quantities 0                                 -> "You did not choose any product"
- Quantity "abc" or "-1" (type it with the dev tools) -> "Invalid quantity"

INTEGRATION CONTRACT (give this to the other four members)
- Login page writes a cookie named "username":  setcookie( "username", $name );
- Store page posts to purchase.php; one number input per product named qty_<product id>
  (example: name = "qty_3"); the submit button is named "submit".
- Database: tables customers( id, username, credit_balance ) and products( id, name, price ).
  connect.php must leave an open connection in $database.

WHEN INTEGRATING: delete fake_login.php, store.php and connect.php (the stand-ins) and use
the team's real files. If their connection variable is not $database, change that name in
purchase.php.

IF YOUR LAB USES THE OLD mysql_* FUNCTIONS (PHP 5), each call maps one to one:
 mysqli_connect( h, u, p )            = mysql_connect( h, u, p )
 mysqli_select_db( $db, "name" )      = mysql_select_db( "name", $db )
 mysqli_query( $db, $q )              = mysql_query( $q, $db )
 mysqli_fetch_row( $r )               = mysql_fetch_row( $r )
 mysqli_real_escape_string( $db, $s ) = mysql_real_escape_string( $s )
 mysqli_error( $db )                  = mysql_error()
 mysqli_affected_rows( $db )          = mysql_affected_rows()
 mysqli_close( $db )                  = mysql_close( $db )
Note the swapped argument order in select_db and query.
