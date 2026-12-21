# USJ Boarding Finder

## Setup (XAMPP)
1. Copy the `boarding-finder` folder into `htdocs`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database.sql`.
4. Open http://localhost/boarding-finder/

## Create the admin
Register normally, then run:

    UPDATE users SET role='admin' WHERE email='your@email.com';

## Test listing for the approval page
Register an owner account, note its id, then run (replace 2 with that id):

    INSERT INTO listings (owner_id, title, address, price)
    VALUES (2, 'Test Room', 'Gangodawila, Nugegoda', 12000);
