~Installation Guide~
Step 1: Unzip the folder web_portal.zip
Step 2: go into web_portal directory
cd web_portal
Step 3: run composer install --no-scripts
Step 4: Create database in mysql
- CREATE DATABASE web_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON web_portal.* TO 'your_user'@'localhost';
FLUSH PRIVILEGES;
Step 5: Edit web_portal/application/config/database.php
edit the following values
- username
- password
- database
Step 6: Run db seeder
php index.php databaseseeder run
Step 7: Edit web_portal/application/config/config.php
Scroll to the last line of the file and put in your stripe credential
$config['stripe_secret_key'] = '';
$config['stripe_publishable_key'] = '';

Step 8: php -S localhost:8000
Step 9: Login to the web_portal using the follow credential
username: admin
password: password123

For email service
Step 10: edit web_portal/application/config/email.php
Update your email credential. Remember to activate 2 FA app password on your gmail acc.

~Web Portal Features~
- User Management Page
  - Create user
  - List users
  - Update user
  - Delete user
- Product Page
  - Create Product
  - List Products
  - Update Product
  - Delete Product
- Purchase Order Page
  - Create Purchase Order
  - List Purchase Orders
  - View Receipt
  - View Purchase Invoice
  - Make Payment
- Payment Receipt Page
  - List of Receipts
  - View Receipt

~API endpoints~
http://localhost:8000/api/get_receipt => Get all Receipts
http://localhost:8000/api/get_invoice => Get All Invoices

Library
1) dompdf
2) stripe