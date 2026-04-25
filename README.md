# 🎓 Alumni Management System

A full-stack **Alumni Management System** built using **PHP, MySQL, HTML, CSS, and JavaScript**, designed to streamline alumni engagement, institutional management, and communication.

---

## 📌 Overview

This system provides a centralized platform for managing alumni data, events, announcements, and institutional activities. It enables administrators to efficiently manage records while allowing alumni to stay connected with their institution.

---

## ✨ Features

* 🔐 Role-based login (Admin, Staff, Alumni)
* 👤 Alumni profile management (job, contact, photo)
* 📅 Event management (create, register, feedback)
* 📢 Announcement system with moderation
* 🧑‍💼 Executive committee management
* 🔍 Alumni directory & search
* 📄 PDF report generation using **FPDF**
* 📊 Centralized data handling

---

## 📸 Screenshots
![img](assets/images/Screenshot%202024-11-27%20224247.png)
![img](assets/images/Screenshot%202024-11-27%20230619.png)
![img](assets/images/Screenshot%202024-11-27%20230950.png)
![img](assets/images/Screenshot%202024-11-27%20230909.png)
![img](assets/images/Screenshot%202024-11-16%20164338.png)
![img](assets/images/Screenshot%202024-11-16%20164416.png)
![img](assets/images/Screenshot%202024-11-16%20164704.png)
![img](assets/images/Screenshot%202024-11-16%20164811.png)
![img](assets/images/Screenshot%202024-11-16%20164900.png)
![img](assets/images/Screenshot%202024-11-16%20165953.png)
![img](assets/images/Screenshot%202024-11-16%20165342.png)
![img](assets/images/Screenshot%202024-11-16%20165845.png)
![img](assets/images/Screenshot%202024-11-16%20165806.png)

---

## 🧱 Project Structure

```
miniproject/
│
├── admin/                # Admin panel (includes FPDF)
│   └── fpdf/             # PDF generation library
│
├── alumni/               # Alumni features & dashboard
├── staff/                # Staff access
├── home/                 # Public pages (homepage, login)
│
├── database/
│   └── schema.sql        # Database structure
│
├── assets/
│   └── images/           # Project screenshots
│
├── .gitignore
```

---

## 🛠️ Technologies Used

**Frontend**

* HTML
* CSS
* JavaScript

**Backend**

* PHP

**Database**

* MySQL

**Tools**

* XAMPP (Localhost)
* phpMyAdmin

---

## 🗄️ Database Setup

* Database Name: `mini_ams`

### Steps:

1. Open phpMyAdmin
2. Create database:

   ```
   mini_ams
   ```
3. Import:

   ```
   database/schema.sql
   ```

---

## ⚙️ Installation & Setup

### 1. Clone Repository

```
git clone https://github.com/mariajose-dev/Alumni-Management-System.git
```

### 2. Move Project

Place inside:

```
C:\xampp\htdocs\
```

### 3. Start Server

* Start Apache and MySQL in XAMPP

### 4. Run Project

Open:

```
http://localhost/miniproject
```

---

## 📄 PDF Feature

* Implemented using **FPDF**
* Located in:

```
admin/fpdf/
```

* Used by admin to generate downloadable reports

---

## 👥 User Roles

### 👑 Admin

* Full system control
* Manage staff, alumni, courses, departments
* Manage events, announcements, executive committee

### 🧑‍🏫 Staff

* View events and announcements
* Executive staff can manage events and moderate announcements

### 🎓 Alumni

* Register and manage profile
* Participate in events
* Submit announcements (moderated)

---

## 🚀 Advantages

* Centralized data management
* Improved alumni engagement
* Efficient event handling
* Reduced manual work
* Modular and scalable structure

---

## 🔮 Future Enhancements

* Improved security & validation
* Email/SMS notifications
* Performance optimization
* Deployment to live server

---

## 👩‍💻 Author

**Maria Jose**
GitHub: https://github.com/mariajose-dev

---

## 📌 Note

This project was developed as a **BCA Mini Project** for academic purposes.
