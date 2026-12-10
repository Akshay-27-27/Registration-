ONLINE REGISTRATION FORM - PROJECT GUIDE

Files in this project:
1. index.html  - Registration form and page structure (HTML)
2. style.css   - Page design and responsive styling (CSS)
3. script.js   - Client-side validation and interaction (JavaScript + jQuery)
4. submit.php  - Receives POST data, validates it, and displays the formatted result (PHP)

REQUIREMENTS
- PHP 8 or later
- A local PHP server such as XAMPP, WAMP, MAMP, or PHP built-in server
- Internet connection for the jQuery CDN and Google Fonts (the form and PHP still work without Google Fonts)

RUN LOCALLY WITH XAMPP
1. Install and open XAMPP.
2. Start Apache.
3. Copy the complete Online_Registration_Form folder into:
   C:\xampp\htdocs\
4. Open this URL in your browser:
   http://localhost/Online_Registration_Form/
5. Fill in the form and click "Submit application".
6. PHP processes the submitted details and displays the application summary.
   Use "Print application" to print or save it as PDF.

ALTERNATIVE: PHP BUILT-IN SERVER
1. Open a terminal inside this project folder.
2. Run: php -S localhost:8000
3. Open: http://localhost:8000

CLOUD HOSTING
This project requires a hosting provider that supports PHP. Static-only hosting such as GitHub Pages will NOT execute submit.php.
A beginner-friendly option is a PHP hosting service such as InfinityFree or another PHP-enabled host:
1. Create an account with a PHP-enabled hosting provider.
2. Create/activate a website and open its File Manager.
3. Upload all four project files into the website's public web directory (often named htdocs or public_html).
4. Make sure index.html and submit.php are in the same directory.
5. Open the website URL supplied by the hosting provider and test the form.
6. Do not upload real personal information for a classroom demo unless you have appropriate permission and secure storage.

IMPORTANT
- This is an academic demonstration. It validates and displays the submitted information but does not save it to a database or email it.
- For a real registration system, add HTTPS, secure database storage, CSRF protection, privacy notice, access controls, and server-side validation.
- Replace the course choices and labels with your institution's actual requirements if needed.

TECHNOLOGIES USED
HTML5, CSS3, JavaScript, jQuery 3.7.1, PHP.
