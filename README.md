Assignment Task Summary

Initial setup: Local Laravel Setup and Environment Configuration

Downloaded and extracted the provided Laravel project.
Configured the project to run locally using localhost:8000 instead of the production domain.
Updated the .env file to switch from https://da.adlynk.in/ to http://localhost:8000.
Imported the provided db.sql file into MySQL, ensuring database connectivity.
Generated the application key using:
php artisan key:generate
Successfully launched the Laravel application locally and verified the login page.
Login page screenshot captured as proof of completion for Task 1. 

Zentrix - Assignment

Task 2: Integrating HTML Calendar Template into Laravel

Downloaded and extracted the provided HTML template.
Located the calendar file at:
html/vertical-menu-template/app-calendar.html
Created a new Laravel route:
/html-page
Implemented a controller function to return the calendar view properly.
Ensured assets (CSS, JS) load correctly within Laravel’s public directory.
Verified that the calendar page renders correctly when accessed via:
http://localhost:8000/html-page
This satisfies the requirement of embedding the HTML calendar into the Laravel project. 

Zentrix - Assignment

Task 3: Selenium Automation Script (Python)

Created a Python Selenium automation script with the following behavior:
Launches Chrome in maximized mode to ensure:
Sidebar toggle is unnecessary
All UI elements remain visible
Opens the Laravel login page on localhost:8000
Automatically fills dummy email and password credentials
Uses time.sleep() at logical intervals so the automation flow is visible in real time
Submits the login form
Logs out using a separate dashboard route, created to correctly utilize the logout button
Switches to a new browser tab
Redirects to /html-page to display the calendar page
Closes the browser gracefully
Prints a confirmation message in the terminal before exiting
The script avoids using the production domain and strictly operates on the local environment for reliability and reproducibility.


Final Outcome

All three tasks were completed as per the assignment requirements:
Laravel project running locally with database integration
HTML calendar successfully integrated into Laravel
