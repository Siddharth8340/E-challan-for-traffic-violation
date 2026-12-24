# E-challan-for-traffic-violation

A PHP and MySQL application for recording traffic violations and checking fines. Drivers can look up a challan by number. Traffic officers can issue a challan against a registered vehicle and a rule in the database.

**Use this project locally with test data.** The payment flow simulates card verification against a local table. It does not process real payments. Never enter real card details, PINs or personal information.

## Run locally with XAMPP

Use **[SOURCE CODE/FRONT END](SOURCE%20CODE/FRONT%20END/)** for the steps below. It matches the supplied database schema.

### 1. Get the project

Start Apache and MySQL in XAMPP. In PowerShell, run the following commands for a fresh checkout. If you already have the project under `htdocs`, open that folder in PowerShell and skip cloning.

```powershell
Set-Location C:\xampp\htdocs
git clone https://github.com/Siddharth8340/E-challan-for-traffic-violation.git E-CHALLAN--master
Set-Location E-CHALLAN--master
```

Use PHP with MySQLi and mysqlnd enabled. The compiled stylesheets are included. No frontend build is required.

### 2. Prepare the database

If your local `challan` database already contains the project tables and data, skip to step 3. Importing the sample rows again can cause duplicate-key errors.

The [schema](SOURCE%20CODE/BACK%20END/SCHEMA.txt) and [sample records](SOURCE%20CODE/BACK%20END/INSERTED%20VALUES.txt) contain plain-text headings. Run this PowerShell block from the repository root to extract the SQL in dependency order. It copies the statements to your clipboard without modifying the database.

```powershell
$schema = Get-Content 'SOURCE CODE/BACK END/SCHEMA.txt' -Raw
$tables = [regex]::Matches($schema, '(?is)CREATE TABLE .*?;') | ForEach-Object { $_.Value }
$rows = Get-Content 'SOURCE CODE/BACK END/INSERTED VALUES.txt' | Where-Object { $_ -match '^INSERT INTO ' }
Set-Clipboard -Value (($tables + $rows) -join [Environment]::NewLine)
```

1. Open [phpMyAdmin](http://localhost/phpmyadmin/) and create an empty database named `challan`.
2. Select that database, open the **SQL** tab, paste the clipboard contents and click **Go**.
3. Check that the import created 11 tables. The seed data includes 11 rules, 3 challans and 5 violation records.

### 3. Connect and open the portal

Check [dbconnect.php](SOURCE%20CODE/FRONT%20END/dbconnect.php). The defaults are `localhost`, database `challan`, user `root` and an empty password. Match these settings to your local installation. Keep private credentials out of Git.

Open [the local homepage](http://localhost/E-CHALLAN--master/SOURCE%20CODE/FRONT%20END/index.php). If your folder has a different name, change the first path segment in the URL.

### 4. Verify a fresh installation

- In **Quick challan check**, enter `11925` and click **Check**. The supplied records should show rule `309`, parking in a no-parking zone, and a total of ₹4,350.
- Try `12476` to see multiple violations on one challan. The total comes from `challan.TOTAL_AMT` and can differ from the sum of the listed penalties.
- Scroll to **Violation schedule** and check that the rule codes, names and penalties appear.

These examples refer to the original seed data. A database you have already used may contain different records.

## Using the portal

| Task | Steps |
| --- | --- |
| Check a challan | Enter a positive numeric challan number on the homepage. The result shows the recorded violations, total, date and last two digits of the vehicle RC. **On record** means the entry exists. It does not confirm payment status. |
| Issue a challan | Choose **Issue challan** and use a test account from `police_login`. Enter a unique challan number, place, date, time, driver details, rule code, vehicle RC and amount. The page shows a confirmation dialog when both inserts succeed. |
| Review a fine | Choose **Pay challan**, sign in with a test account from `driver_login` and search by challan number. Review the details before opening the payment form. |
| Simulate payment | Use only the supplied test card records on a disposable local database. The handler attempts to delete the challan and its violations after checking the card details. |

For issuance, use a licence ID from `licence.ID`, a vehicle registration certificate number from `vehicle.RC` and a rule code from `rules.RULE_NO`. For example, enter `102` for the helmet rule. The form accepts the amount separately.

## Project files

| Path | Purpose |
| --- | --- |
| [SOURCE CODE/BACK END](SOURCE%20CODE/BACK%20END/) | Table definitions and sample data |
| [index.php](SOURCE%20CODE/FRONT%20END/index.php) and [home_data.php](SOURCE%20CODE/FRONT%20END/home_data.php) | Homepage, database lookup and violation schedule |
| [police_login.php](SOURCE%20CODE/FRONT%20END/police_login.php) and [issue_challan.php](SOURCE%20CODE/FRONT%20END/issue_challan.php) | Officer sign-in and challan entry |
| [driver_login.php](SOURCE%20CODE/FRONT%20END/driver_login.php), [pay_challan.php](SOURCE%20CODE/FRONT%20END/pay_challan.php), [payment.php](SOURCE%20CODE/FRONT%20END/payment.php) and [after_pay.php](SOURCE%20CODE/FRONT%20END/after_pay.php) | Driver sign-in, review, simulated payment and confirmation |
| [css/home.css](SOURCE%20CODE/FRONT%20END/css/home.css) and [css/materialize.min.css](SOURCE%20CODE/FRONT%20END/css/materialize.min.css) | Responsive homepage and inner-page styles. PHP versions the stylesheet URLs using file modification times. |
| [PROJECT](PROJECT/) | Alternate PHP pages, Materialize assets and [HTML prototypes](PROJECT/html/). Its homepage shares the primary lookup code, but its other pages expect the `traffic` database and some different column names. |
| [Frontend screenshots](SCREENSHOTS/FRONT%20END/) and [database screenshots](SCREENSHOTS/BACK%20END/) | Reference images that may differ from the current interface |

## Known limitations

- **Database constraints.** An unknown RC or rule code can trigger a foreign-key error. The issuance handler writes the challan and violation separately, so a failed second insert can leave a partial record. Check both tables before retrying.
- **Payment history.** The handler deletes the parent challan before its linked violations. The supplied foreign keys can block that operation. There is no reliable paid-history ledger.
- **Local demo only.** Some forms build SQL from submitted values, and the sample database stores passwords and card verification data in plain text. Keep the app and sample files off public servers.
- **Frontend assets.** Google Fonts, icons and some Materialize scripts load from external services. Some inner pages also reference a local `js/materialize.min.js` that is bundled only under `PROJECT/js/`.

## Credits

Original project author: Gunjala Siddharth
