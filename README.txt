SkillForge Complete - Drop into XAMPP htdocs

Installation:
1) Extract this folder to C:\\xampp\\htdocs\\skillforge
2) Open phpMyAdmin and import init.sql (creates skillforge_clone DB and sample courses)
3) In phpMyAdmin, run setup_admin.php through browser to create admin (or run setup_admin.php once): http://localhost/skillforge/setup_admin.php
4) Edit config.php to match your MySQL credentials if needed (defaults: root with no password)
5) Restart Apache and visit http://localhost/skillforge/login.php

Notes:
- Paystack uses the provided test secret. For production, secure your keys and use HTTPS.
- OAuth placeholders exist; replace oauth_google.php and oauth_fb.php with proper flows if needed.
- Use phpMyAdmin to change is_admin flag or use setup_admin.php to create admin user.
