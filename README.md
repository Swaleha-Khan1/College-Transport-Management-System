# College Transport Management System

PHP and MySQL app for managing college bus routes and passes.

## Setup (XAMPP)
1. Copy this folder to `htdocs/transport`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `transport.sql`.
4. For the XML timetable, enable `extension=xsl` in php.ini and restart Apache.
5. Open http://localhost/transport/

## Admin account
Register a normal account, then run this in phpMyAdmin:

    UPDATE users SET role = 'admin' WHERE email = 'your@email.com';