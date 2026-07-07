# 🎓 EduTrack AI – Attendance & Dropout Analysis System

EduTrack AI is a web-based Attendance Management and Dropout Analysis System developed to help educational institutions efficiently manage student attendance, identify at-risk students, and visualize attendance trends through interactive dashboards.

---

## 📌 Project Overview

Managing student attendance manually can be time-consuming and prone to errors. EduTrack AI digitizes the attendance management process while providing analytical insights that help identify students with low attendance who may be at risk of dropping out.

---

## 🚀 Features

- 🔐 Admin Login Authentication
- 👨‍🎓 Student Management
- 📅 Attendance Management
- 📊 Interactive Dashboard
- ⚠️ Dropout Risk Analysis
- 📈 Attendance Analytics
- 📂 Excel Attendance Import
- 🔍 Student Search & Filters
- 👤 Student Profile Page
- 📤 CSV Report Export
- 📷 Student Photo Upload
- 📊 Charts and Visualizations

---

## 🛠 Tech Stack

### Frontend
- HTML5
- CSS3
- JavaScript
- Chart.js

### Backend
- PHP

### Database
- MySQL

### Tools Used
- XAMPP
- phpMyAdmin
- Visual Studio Code
- Git & GitHub
- Render (Deployment)
- Railway MySQL (Cloud Database)

---

## 📁 Project Structure

```
school-attendance-system
│
├── index.php
├── dashboard.php
├── students.php
├── attendance.php
├── analysis.php
├── profile.php
├── report.php
├── upload.php
├── import.php
├── logout.php
├── db.php
├── style.css
├── uploads/
├── vendor/
├── composer.json
└── README.md
```

---

## 📊 Database Tables

### Students
- Student ID
- USN
- Name
- Section
- Age
- Parent Contact
- Attendance Percentage
- Total Classes
- Attended Classes
- Photo

### Attendance
- Attendance ID
- Student ID
- Date
- Status

### Dropout Risk
- Risk ID
- Student ID
- Attendance Percentage
- Risk Level

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/chiraggarg958-byte/school-attendance-system.git
```

---

### 2. Move Project

Copy the project folder into:

```
C:\xampp\htdocs\
```

---

### 3. Start XAMPP

Start:

- Apache
- MySQL

---

### 4. Create Database

Open phpMyAdmin and create:

```
school_attendance
```

Import the SQL database.

---

### 5. Install Dependencies

```bash
composer install
```

---

### 6. Configure Database

Edit `db.php`

For Localhost

```php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "school_attendance"
);
```

For Production

```php
$conn = new mysqli(
    getenv("MYSQLHOST"),
    getenv("MYSQLUSER"),
    getenv("MYSQLPASSWORD"),
    getenv("MYSQLDATABASE"),
    getenv("MYSQLPORT")
);
```

---

### 7. Run

Open

```
http://localhost/school-attendance-system
```

---

## 📸 Screenshots

- Login Page
- Dashboard
- Student Management
- Attendance Page
- Analytics Dashboard
- Student Profile
- Charts

*(Add screenshots here.)*

---

## 🌍 SDG Alignment

**United Nations Sustainable Development Goal**

### 🎯 SDG 4 – Quality Education

EduTrack AI contributes to improving educational outcomes by enabling institutions to monitor attendance, identify students requiring intervention, and make informed decisions using data analytics.

---

## 🔮 Future Enhancements

- Email Notifications
- Parent Portal
- Faculty Portal
- QR Code Attendance
- Face Recognition Attendance
- AI-Based Attendance Prediction
- Mobile Application
- PDF Report Generation
- Role-Based Authentication
- Real-Time Analytics

---

## 👨‍💻 Developers

**Chirag Garg**

B.E. Computer Science & Engineering

BMS Institute of Technology & Management

GitHub:
https://github.com/chiraggarg958-byte

LinkedIn:
https://www.linkedin.com/in/chirag-garg/

---

## 📄 License

This project is developed for educational and academic purposes.

---

## ⭐ Support

If you found this project useful, consider giving it a ⭐ on GitHub.
