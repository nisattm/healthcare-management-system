# Healthcare Record Management System

A comprehensive web-based healthcare management system built with PHP and MySQL. This system allows patients, doctors, and administrators to manage appointments, medical records, and health-related services efficiently.

## Features

### For Patients
- **Appointment Booking**: Book appointments with doctors by selecting city, hospital, department, and available time slots
- **Medical Records**: View diagnosis, treatment plans, and prescriptions
- **Test Results**: Access laboratory test results
- **Reports**: View and download medical reports
- **Emergency Contacts**: Manage emergency contact information
- **Organ Donation**: Register organ donation preferences
- **Ask a Doctor**: Send questions directly to your doctor

### For Doctors
- **Dashboard**: Overview of upcoming appointments and pending requests
- **Patient Management**: View patient profiles, medical history, and records
- **Appointment Management**: Approve or reject appointment requests
- **Medical Records**: Create and manage patient diagnoses, treatments, and prescriptions
- **Test Requests**: Order laboratory tests for patients
- **Reports**: Generate medical reports for patients
- **Q&A System**: Answer patient questions

### For Administrators
- **User Statistics**: View patient and doctor counts
- **Appointment Analytics**: Monitor appointment statistics
- **System Overview**: General system monitoring and management

## Tech Stack

- **Backend**: PHP 8.0+ with PDO
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP/WAMP/LAMP recommended)

## Prerequisites

- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB 10.4+
- Apache Web Server
- XAMPP, WAMP, LAMP, or similar local server environment

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/nisattm/healthcare-management-system.git
```

### 2. Move to Web Server Directory

Copy the `healthcare` folder to your web server's root directory:

- **XAMPP (Windows)**: `C:\xampp\htdocs\`
- **WAMP (Windows)**: `C:\wamp64\www\`
- **LAMP (Linux)**: `/var/www/html/`
- **MAMP (macOS)**: `/Applications/MAMP/htdocs/`

### 3. Create Database

1. Start your MySQL/MariaDB server
2. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
3. Create a new database named `healthcare_db`
4. Import the database:
   - Click on `healthcare_db` database
   - Go to **Import** tab
   - Choose file: `database/healthcare_db.sql`
   - Click **Go**

Or via command line:

```bash
mysql -u root -p healthcare_db < database/healthcare_db.sql
```

### 4. Configure Database Connection

Edit `includes/db.php` if your database credentials are different:

```php
$host = "localhost";
$dbname = "healthcare_db";
$username = "root";
$password = ""; // Add your password if set
```

### 5. Access the Application

Open your browser and navigate to:

```
http://localhost/healthcare/
```

## Default Test Accounts

The database includes sample user accounts for testing:

### Patient Account
- **Email**: `patient@healthcare.com`
- **Password**: `123456`

### Doctor Account
- **Email**: `dr.1.kardiyo.1.8746@healthcare.com`
- **Password**: `123456`

> **Note**: For production use, please change all default passwords and create proper user accounts.

## Project Structure

```
healthcare/
├── assets/
│   └── css/
│       ├── style.css
│       └── jss/
│           ├── booking.js
│           └── turkey_data.js
├── database/
│   └── healthcare_db.sql
├── includes/
│   ├── db.php
│   ├── header.php
│   └── footer.php
├── admin_panel.php
├── appointments.php
├── doctor_dashboard.php
├── doctor_patient_view.php
├── doctor_patients.php
├── doctor_test_requests.php
├── index.php
├── login.php
├── logout.php
├── medical_records.php
├── organ_donation.php
├── patient_dashboard.php
├── profile.php
├── questions.php
├── register.php
├── reports.php
├── tests.php
├── visit_history.php
├── .gitignore
└── README.md
```

## Database Schema

The system uses the following main tables:

| Table | Description |
|-------|-------------|
| `users` | Stores patient, doctor, and admin information |
| `appointments` | Manages appointment bookings |
| `medical_records` | Stores diagnosis, treatment, and prescriptions |
| `questions` | Patient-doctor Q&A system |
| `reports` | Medical reports and sick leave documents |
| `tests` | Laboratory test requests and results |
| `emergency_contacts` | Patient emergency contacts |
| `organ_donations` | Organ donation preferences |
| `system_hospitals` | List of hospitals by city and district |
| `announcements` | System announcements |

## Security Features

- Password hashing using PHP's `password_hash()` function
- PDO prepared statements to prevent SQL injection
- Session-based authentication
- Role-based access control (Patient, Doctor, Admin)
- Input validation and sanitization

## Screenshots

### Home Page
The landing page displays system features and login options for patients, doctors, and administrators.

### Patient Dashboard
Patients can view upcoming appointments, medical records, and manage their health information.

### Doctor Dashboard
Doctors can manage appointments, view patient information, and create medical records.

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for details.

## Support

If you encounter any issues or have questions, please open an issue on GitHub.

---

**Note**: This project is a demonstration/educational healthcare management system and should not be used for actual medical record keeping without proper security audits and compliance with healthcare regulations (HIPAA, KVKK, etc.).
