# Corner POS – Complete Point-of-Sale System

## A. Project Overview

Corner POS is a web-based retail Point-of-Sale application developed as an academic project for **IT0049 – Web System Technologies**.

It helps staff manage products, customers, staff accounts, inventory, and sales transactions. Staff can record sales, check remaining stock, review transaction history, and monitor store information through the Dashboard.

Each sale represents one product transaction. A transaction can include multiple units of that product, and selecting a customer is optional.

## B. Configure .env settings

CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/cadag/POS-Project/'

database.default.hostname = localhost
database.default.database = pos_system_db
database.default.username = root
database.default.password = ''
database.default.DBDriver = MySQLi
database.default.port = 3306

## C. Formulate Database

Open `http://localhost/phpmyadmin` and create `pos_system_db`

## D. Access Corner POS

`https://cornerpossystem.ifree.page/login`

Guests are redirected to login. Sign in using your provisioned staff account.

**USERNAME: joseph.calleja**
**PASSWORD: joseph@pos4cc.**

## E. Hosted Link

`https://cornerpossystem.ifree.page/login`

## F. How to Use the System

### Log in

Open the application, enter your staff username and password, and select **Log in**.

### Add products

Open **Products**, select **Add product**, enter a name, price, and initial stock, optionally upload an image, and save. Use View, Edit, and Delete actions to manage existing products. Deletion requires confirmation and is unavailable for referenced products.

### Manage customers

Open **Customers** to add or update customer names, email addresses, and optional phone numbers. Use search and pagination to locate records.

### Manage staff

Open **Staff** to create accounts using a full name, unique username, password, and optional avatar. Leave the password field blank when editing if it should remain unchanged.

### Record a sale

1. Open **Record Sale**.
2. Select a product and check its current stock.
3. Enter a positive whole-number quantity.
4. Optionally select a customer.
5. Review the estimated total.
6. Select **Confirm sale**.
7. Review the saved transaction details.

### Check inventory

Open **Products** to check updated stock and status labels. Filter for low-stock or out-of-stock products when needed.

### View Sales History

Open **Sales History**. Search transactions, apply date filters, browse pages, or open an individual transaction.

### Monitor the Dashboard

Review revenue, transaction counts, recent sales, inventory totals, and restocking alerts on the Dashboard.

### Log out

Open the account menu in the top navigation and select **Log out**.
