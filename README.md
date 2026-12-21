# USJ Boarding Finder

Admin-verified boarding house finder for USJ students.

## Problem
Boarding information is scattered and hard to trust. Listings here are
checked by an admin before approval.

## User roles
- Student: search approved listings, send inquiries, write reviews
- Owner: manage their own listings and reply to inquiries
- Admin: approve or reject listings and manage users

## Usage
1. Register as a student or boarding owner, then log in.
2. The admin opens **Listings** to approve or reject pending places.
3. The admin opens **Users** to search, change roles or delete accounts.

## Technologies
HTML, CSS, JavaScript, Bootstrap, PHP, MySQL, Git and GitHub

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
