# Dynamic Grid with Expanded View & Column Configuration (Yii2 + MySQL)

This project is a complete implementation of the L1 Interview Task. It implements a fully dynamic records grid featuring inline row details, AJAX filtering, dynamic column configurations with toggle switch UI controls, database state persistence, and native Excel export.

---

## 🛠️ Technology Stack

- **Backend Framework**: Yii 2 (Basic Template)
- **Database**: MySQL / MariaDB (MariaDB 10.4.32 in XAMPP)
- **Frontend Frameworks**: Bootstrap 5 (Styling & Modals), jQuery 3.7.1
- **AJAX Interactions**: Yii2 Pjax, jQuery AJAX requests
- **PHP Version**: PHP 8.2.12
- **Excel Generation**: PhpSpreadsheet v5.8

---

## 🌟 Implemented Features

1. **AJAX Grid Column Configuration**:
   - Access the Grid Configuration Panel by clicking the **"Configure Columns"** button.
   - Column toggles load dynamically via **AJAX GET** from the server (`actionGetConfig`) when the modal opens.
   - Toggle buttons are formatted as `Label (column_key)` (e.g. `File Number (file_number)`).
   - Configuration is saved to the MySQL database via **AJAX POST** (`actionSaveConfig`).
   - The grid updates instantly without a full page reload by reloading the **Yii2 Pjax** grid container.
   - Persistent settings: on page refresh, the grid loads using the last saved state from the database.

2. **AJAX Inline Row Expansion**:
   - Each claim row has an expand icon (`↓`).
   - Clicking `↓` sends a GET request to fetch detailed sub-rows (claim histories) via **AJAX** (`actionDetails`).
   - Results are rendered inline inside a full-width sub-row.
   - Single-row expansion: expanding a row automatically collapses any other expanded rows.

3. **AJAX Filters**:
   - Each visible column is equipped with an active filter input (e.g. text inputs for strings/numbers, date inputs for `Invoice Date` and `Closing Date`).
   - Typing or changing dates updates the grid contents dynamically without page reloads (via Pjax).

4. **Excel Export Exporter**:
   - A **"Download Excel"** button generates and streams a native `.xlsx` sheet.
   - Outputs all 14 columns, bolds headers, auto-sizes column widths, and formats currency values (Expenses, Sales Tax, Payment, Balance, Loss) with custom format masks (`$#,##0.00`).

5. **Premium Look & Feel**:
   - Clean card-based layout with soft shadows and Indigo accents (`#4f46e5`).
   - Loaded Google Fonts (`Outfit`) for high-quality dashboard typography.

---

## 📂 Project Structure

Key code files created/customized:

- `db.sql` (Project Root): SQL database installation and seeding script.
- `config/db.php`: Database connection credentials configuration.
- `models/ColumnConfig.php`: ActiveRecord model for column configuration.
- `models/ClaimRecord.php`: ActiveRecord model for claim records.
- `models/HistoryRecord.php`: ActiveRecord model for child history details.
- `models/ClaimRecordSearch.php`: Search model handling sorting and AJAX filtering logic.
- `controllers/ClaimController.php`: Primary controller handling index loading, details rendering, config fetching/saving, and Excel compiling.
- `controllers/SiteController.php`: Redirects the default home page to the Claims Grid dashboard.
- `views/claim/index.php`: Renders GridView, modals, and houses AJAX triggers.
- `views/claim/_details.php`: Sub-table layout for inline row expansion.
- `views/layouts/_header.php`: Customized navbar brand and links.
- `views/layouts/_head.php`: Injects preconnect fonts links.
- `web/css/site.css`: Custom stylesheet containing global layout adjustments and design tokens.

---

## 🚀 Setup & Installation Instructions

Follow these steps to deploy and test the application locally in XAMPP:

### Step 1: Copy Project Files
Copy or extract the project directory to your XAMPP root folder:
```
C:\xampp\htdocs\yii2-grid
```

### Step 2: Set up Database & Seeds
1. Open your **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Run the database script provided in the root of the project to create the `yii2_grid` database, create tables, and populate it with seed dummy records:
   - **Option A (Command Line)**:
     ```bash
     C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\yii2-grid\db.sql
     ```
   - **Option B (phpMyAdmin)**:
     Open `http://localhost/phpmyadmin/`, create a database named `yii2_grid`, select it, click the "Import" tab, choose the `C:\xampp\htdocs\yii2-grid\db.sql` file, and click Go.

### Step 3: Configure Database Credentials
If your MySQL host uses a username/password other than `root` (with empty password), update the settings inside:
`C:\xampp\htdocs\yii2-grid\config\db.php`

### Step 4: Run the Application
Open your web browser and navigate to:
```
http://localhost/yii2-grid/web/
```
*(The home page will automatically redirect you directly to the claims dashboard at `http://localhost/yii2-grid/web/index.php?r=claim/index`)*.
