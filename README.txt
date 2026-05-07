WATER RECYCLING SYSTEM WEBSITE - SETUP GUIDE
=============================================

FILES INCLUDED:
- index.php (Homepage)
- register.php (User registration)
- logout.php (Logout handler)
- contact.php (Contact form)
- about.php (About page)
- navbar.php (Navigation)
- style.css (All styling)
- script.js (JavaScript)

HOW TO RUN:
-----------
Option 1: Using XAMPP/WAMP/MAMP
1. Copy all files to htdocs/water-recycling/
2. Start Apache server
3. Open browser → http://localhost/water-recycling/

Option 2: Using PHP built-in server
1. Navigate to folder in terminal
2. Run: php -S localhost:8000
3. Visit http://localhost:8000

FEATURES:
---------
- Responsive design (works on mobile/desktop)
- Session-based demo login/registration
- Animated statistics on scroll
- Contact form with logging (contact_log.txt)
- No database required (session/demo storage)

DEMO LOGIN:
-----------
Click "Demo Login" on register page OR use:
http://localhost/water-recycling/logout.php?demo_login=1

CUSTOMIZATION:
-------------
- Edit style.css for colors/themes
- Modify content in each PHP file
- Add database by replacing session storage in register.php

MESSAGE FROM DEVELOPER:
-----------------------
This project highlights the critical issue of underdeveloped
electronic water recycling systems worldwide. Use it for
advocacy, awareness, or as a foundation for real deployment.

LICENSE: Free for educational and non-profit use.