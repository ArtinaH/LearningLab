# Learning Lab 
#### Video Demo: https://youtu.be/OrMWamI21xo
#### Description:
TODO here

# Learning Lab Web Application

**Learning Lab** is a web application designed to provide an interactive platform where users can **register, explore courses, view course details and prices, and manage their own courses**. Users can add, edit, or delete courses, making it a flexible environment for both learners and course creators. The project was built primarily using **PHP** along with **HTML, CSS, JavaScript, Bootstrap**, and **XAMPP** as a local database server.  

This project was quite challenging, and I decided to focus on PHP because I am more comfortable with it. Additionally, I incorporated JavaScript to implement features like a language translator, which allowed me to improve my JavaScript skills despite it being more difficult for me. Bootstrap was used to make the website **responsive across devices**, which simplified layout and styling for mobile, tablet, and desktop screens.

---

## Features

### Core Functionality
- **User Registration & Authentication:** Users can register and log in to access the platform.  
- **Password Hashing:** User passwords are securely stored using `password_hash()` and verified with `password_verify()` to ensure credentials are not stored in plain text.  
- **Course Management:** Users can add new courses, edit existing courses, or delete them.  
- **Course Browsing:** All courses are listed on the homepage with their description, price, teachers, and other details.  
- **Language Translator:** Users can translate course details into **English, French, German, or Spanish** using JavaScript.  
- **Dashboard Statistics:** The homepage displays the total number of courses and users.  
- **Responsive Design:** Built using **Bootstrap** to ensure the website works well on all device sizes.  
- **Admin Controls:** Admin users can edit or delete other users and view statistics including total admins.  

### Pages Overview
1. **Home Page:**  
   - Displays all courses and summary statistics.  
   - Includes the language translator for course details.  
   - Styled with attention to responsiveness and visual appeal using Bootstrap (this took the longest to design).  

2. **About Page:**  
   - Provides simple information about the website’s mission and purpose.  

3. **Course-h Page:**  
   - Lists all available courses.  
   - Allows adding, editing, and deleting courses.  

4. **Course Page:**  
   - Focuses on course management functionality for users.  

5. **Profile Page:**  
   - Users can update their personal information such as username and password.  

6. **Settings Page:**  
   - Displays detailed statistics: total users, total courses, and total admins.  
   - Admins can edit or delete other users.  

---


## File Structure and Purpose

- `home.php` – The homepage; displays all courses and shows total users and courses.  
- `about.php` – About page; describes the mission and purpose of Learning Lab.  
- `course-h.php` – Course listing page; allows users to browse courses and add, edit, or delete them.  
- `course.php` – Course management page for individual course details.  
- `profile.php` – User profile page; allows users to view and update their information.  
- `settings.php` – Admin settings page; displays total users, courses, and admins; allows admins to edit or delete users.  
- `login.php` – Login page for users to authenticate into the system.  
- `loginLogic.php` – Handles login form submission and user authentication.  
- `logout.php` – Logs users out and ends their session.  
- `addCourses.php` – PHP logic for adding new courses to the database.  
- `updateCourse.php` – PHP logic for updating existing course information.  
- `updateUsers.php` – PHP logic for updating user account information.  
- `editCourse.php` – Provides functionality to edit course details from the frontend.  
- `editUsers.php` – Provides functionality to edit user details from the frontend.  
- `deleteCourse.php` – Deletes a selected course from the database.  
- `deleteUsers.php` – Deletes a selected user from the database.  
- `config.php` – Contains database connection configuration for XAMPP / MySQL.  
- `style.css` – Contains all custom styling and overrides for the website.  
- `users.php` – Handles the user registration logic.  
- `coursesView.php` – Displays courses and handles adding new courses from the frontend.  
- `signup.php` – Registration page where users can create a new account.  

**Database Included:**  
- The project includes the database file `wb.sql` which can be imported into XAMPP/MySQL to set up all tables and sample data.

---

## Design Choices and Challenges

1. **Why PHP:**  
   I chose PHP as the main backend language because I am more comfortable with it, and it integrates smoothly with XAMPP for database management.  

2. **Password Security:**  
   All user passwords are securely hashed using `password_hash()` and verified using `password_verify()`, preventing plain-text storage.  

3. **Language Translator:**  
   Implemented in JavaScript to allow course details to be translated into multiple languages. This was challenging but helped me improve my JS skills.  

4. **Responsive Design with Bootstrap:**  
   Bootstrap was used to make the website responsive on all devices. It simplified layouts, navigation, and styling, especially for mobile and tablet screens.  

5. **Homepage Styling:**  
   The homepage was the most time-consuming to design due to its complex layout, statistics dashboard, and responsiveness.  

6. **User and Admin Management:**  
   Admins have additional privileges to manage users, implemented carefully to ensure security and functionality.

---

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript, Bootstrap  
- **Backend:** PHP  
- **Database:** MySQL (via XAMPP, included as `wb.sql`)  
- **Server:** XAMPP local server for development and testing  

---
