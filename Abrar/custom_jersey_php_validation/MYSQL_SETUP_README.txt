CUSTOM JERSEY STUDIO - MYSQL INTEGRATION
========================================

WHAT CHANGED
- Existing form, validation, price calculation, image upload and success-page layout are preserved.
- config.php now creates a PDO connection.
- process.php inserts one order into custom_orders and every player into custom_order_players.
- success.php shows the database Order ID.
- custom_jersey_schema.sql creates the two database tables.

SETUP (XAMPP)
1. Extract this folder into htdocs (keep the folder name custom_jersey_php_validation).
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Click Import, choose custom_jersey_schema.sql and click Go.
   The SQL creates/uses the database named threaded_stories.
   If you already have a database with that name, the tables will be added if absent.
5. Open config.php. Default XAMPP credentials are:
      host = localhost
      database = threaded_stories
      username = root
      password = (blank)
   Change these if your MySQL username/password differ.
6. Open http://localhost/custom_jersey_php_validation/index.php
7. Submit a test order with at least 8 players and a required player design image.
8. A successful page should show "Database Order ID".

VERIFY IN PHPMYADMIN
- Select threaded_stories.
- Open custom_orders: one row should exist for the submitted order.
- Open custom_order_players: 8 rows should exist for an 8-player order.
- Both tables are linked by order_id.

IMPORTANT
- Existing uploaded image files remain in the uploads folder.
- The database stores image filenames, not the binary image contents.
- Do not delete uploads/ because the saved filenames point to files there.
- This package is the Custom Jersey Studio subproject, not the entire main website.
