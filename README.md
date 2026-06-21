# University Result Management System

This is a comprehensive Web Technologies assignment demonstrating a modern, responsive web application built with HTML, CSS, PHP, and MySQL.

## Features Developed
- **Modern User Interface:** Built entirely with raw CSS featuring glassmorphism, responsive grids, dark gradients, and vibrant colors without relying on Tailwind.
- **Role-Based Workflows:** Separate interfaces for an Administrator to upload datasets and for Students to securely view their grades.
- **PDF Extraction:** Uses `smalot/pdfparser` to parse uploaded university PDFs to isolate structured result data line by line.
- **PDF Report Generation:** Uses `dompdf/dompdf` to dynamically map and export individual grades into an elegant PDF.
- **Excel Batch Export:** Uses `phpoffice/phpspreadsheet` to construct secure Excel workbooks containing an entire class's grades.

## Folder Structure
- `css/style.css`: Contains all visual styles for the app.
- `index.php`, `dashboard.php`, `result.php`: The student portal flow.
- `admin.php`, `upload.php`: Administrative upload routines.
- `download_pdf.php`, `class_results.php`: Dynamic file generation scripts.
- `database.sql`: The database schema mapped for Subject 1, Subject 2, Subject 3, Subject 4, Subject 5.
- `mock_results.pdf`: Example PDF to test the `upload.php` logic.

**Everything you need is included in this folder.** You do **not** need to use Composer or download any outside libraries, as the `vendor/` directory has been thoughtfully packaged within this zip file so you can begin testing immediately.

## 🚀 How to Run this Project (Instructor Guide)

### Option 1: Using XAMPP / WAMP
1. Unzip this folder and place it directly into your `htdocs` directory (XAMPP) or `www` directory (WAMP).
2. Open your web browser and navigate to the project directory: `http://localhost/Project_2/admin.php`

### Option 2: Using Native PHP & MySQL (Without XAMPP)
1. Ensure your local MySQL service is running.
2. Open a Terminal / Command Prompt inside this folder.
3. Start PHP's built-in web server by typing:
   ```bash
   php -S localhost:8000
   ```
4. Open your web browser and navigate to: `http://localhost:8000/admin.php`

---

### Step 2: Configure Database Credentials
- Open **`config.php`** located in the root folder.
- On **Line 7**, verify the `$dbPass` matches your MySQL root password. (Most local XAMPP setups default to an empty password string: `$dbPass = '';`).
- *Note: Our `config.php` script is programmed to automatically execute `CREATE DATABASE` and construct all the necessary MySQL tables for you the moment you visit the website, saving you time.*

4. **Testing Workflow & Features**
   - **Step 1 (Admin Upload):** On `admin.php`, click "Select Result PDF" and upload the compiled test file provided: `mock_results.pdf`. Hit "Upload". Our PHP algorithm evaluates the raw dataset inside the PDF and efficiently translates its text into the database!
   - **Step 2 (Student Experience):** Navigate to `http://localhost/Project_2/index.php`.
   - **Step 3 (Authentication):** Log in using any ID from the PDF, for example: **`00114812723`**
   - **Step 4 (Validation):** Observe how the Student Dashboard loads dynamically. Our logic adapts intelligently—try opening the **Semester 4** result, and then the **Semester 5** result to view entirely distinct subject lists and Excel generation maps.


