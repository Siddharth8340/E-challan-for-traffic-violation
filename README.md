# E-Challan — Traffic Violation & Penalty Management System

An organized traffic penalty management system built with **PHP**, **MySQL**, and **HTML/CSS**, upgraded with a modern, responsive drop-in stylesheet that preserves all existing PHP logic and HTML markup.

---

## Project Structure

```text
E-CHALLAN--master/
├── README.md
├── SCREENSHOTS/
├── PROJECT/                     # Full PHP + MaterializeCSS web root (with css/, js/, html/)
└── SOURCE CODE/
    ├── BACK END/
    │   ├── SCHEMA.txt           # MySQL table definitions (POLICE, POLICE_LOGIN, LICENCE, DRIVER, etc.)
    │   └── INSERTED VALUES.txt  # Sample seed data for testing
    └── FRONT END/
        ├── dbconnect.php        # MySQL connection (host: localhost, user: root, db: challan)
        ├── index.php            # Portal home (choose Issue Challan or Pay Challan)
        ├── driver_login.php     # Driver authentication
        ├── pay_challan.php      # Lookup challan by Challan No. and review violation details
        ├── payment.php          # Card payment form
        ├── after_pay.php        # Payment confirmation
        ├── police_login.php     # Traffic police authentication
        ├── issue_challan.php    # License verification & violation entry form
        ├── after_issue.php      # Challan issuance confirmation
        └── css/
            └── materialize.min.css
```

---

## Core Features & User Flows

1. **Portal Home (`index.php`)**
   - Entry point where users select either **Issue Challan** (traffic police) or **Pay Challan** (drivers).
2. **Driver Flow**
   - `driver_login.php` → Authenticate with driver credentials.
   - `pay_challan.php` → Search by Challan No. and inspect violation metadata (Place, Date, Time, Vehicle RC No., Rule Broken, Total Amount).
   - `payment.php` → Enter credit/debit card details and submit payment.
   - `after_pay.php` → Displays payment confirmation.
3. **Police Flow**
   - `police_login.php` → Authenticate with officer credentials.
   - `issue_challan.php` → Verify driver license number and record a new violation.
   - `after_issue.php` → Displays challan issuance confirmation.

---

## Local Setup (XAMPP / WAMP)

1. **Install & Start Server**
   - Start **Apache** and **MySQL** in the **XAMPP** (or WAMP) Control Panel.
2. **Place Project Files**
   - Copy the `E-CHALLAN--master` folder into your web root (e.g., `C:\xampp\htdocs\e-challan--master\`).
3. **Create the Database**
   - Open `http://localhost/phpmyadmin`.
   - Create a new database named `challan`.
   - Run the SQL statements from `SOURCE CODE/BACK END/SCHEMA.txt` to create the tables, followed by `SOURCE CODE/BACK END/INSERTED VALUES.txt` to load sample records.
4. **Verify Database Config (`dbconnect.php`)**
   - Default connection settings are `localhost`, user `root`, empty password `""`, and database `challan`. Update `dbconnect.php` if your MySQL credentials differ.
5. **Open in Browser**
   - Visit `http://localhost/e-challan--master/SOURCE%20CODE/FRONT%20END/index.php` (or `.../PROJECT/index.php`).

---

## Applying the Modern CSS Stylesheet

The modernized UI is delivered as a **drop-in CSS replacement** (`echallan-modern.css`) with zero changes required to your PHP or HTML structure:

- **Replace `css/materialize.min.css`** inside `SOURCE CODE/FRONT END/css/` (and `PROJECT/css/` if using that folder) with the updated stylesheet.
- **Hard-refresh your browser** (`Ctrl + F5`) so XAMPP serves the new CSS instead of a cached copy.
- **Inner pages note:** Pages such as `driver_login.php`, `police_login.php`, `pay_challan.php`, `payment.php`, `after_pay.php`, `issue_challan.php`, and `after_issue.php` include a CDN Materialize `<link>` after the local `<link>`. If an inner page still displays the legacy dark styling, remove the CDN `<link>` or move it above the local `css/materialize.min.css` `<link>`.

### Visual & Accessibility Highlights
- **Palette:** Neutral off-white canvas (`#FBF8FF`), crisp dark ink (`#1A1B22`), Civic Cobalt primary accent (`#00288E`), and Slate Teal secondary accent (`#006A63`).
- **Typography:** `Plus Jakarta Sans` for headings, `Inter` for body and form controls, and `tabular-nums` alignment for challan numbers, dates, and amounts.
- **Layout & Responsiveness:** Centered card hierarchy, clear focus rings, accessible contrast, full-width footer alignment (including on `index.php`), and clean adaptation across desktop (`1280px`) and mobile (`390px`) viewports.

---

## Credits

- **Original Project Author:** Gunjala Siddharth (`siddharthgunjala8765@gmail.com`)
