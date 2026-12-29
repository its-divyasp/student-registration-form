# Online Student Registration Form

A beginner-friendly college assignment project made with **HTML, CSS, JavaScript, jQuery and PHP**.
The form checks the data in the browser with JavaScript/jQuery, then sends it to PHP with the POST method.
PHP checks the data again and shows a confirmation page. No database is used.

The form is divided into four clear sections:

1. **Personal Information** - Full Name, Email, Phone, Date of Birth, Gender
2. **Educational Information** - USN (University Seat Number), Course
3. **Address Information** - Address
4. **Account Security** - Password, Confirm Password

The USN must have exactly 10 letters or digits (for example `1VT21CS001`).
It is changed to capital letters automatically.

## Files

```
student-registration/
  index.html    -> the registration form
  style.css     -> all the styling
  script.js     -> form validation (JavaScript + jQuery)
  process.php   -> receives the POST data and shows the result page
```

## How to run the project locally with XAMPP

1. Install XAMPP from https://www.apachefriends.org and open the **XAMPP Control Panel**.
2. Copy the whole `student-registration` folder into the `htdocs` folder:
   - Windows: `C:\xampp\htdocs\student-registration`
   - macOS: `/Applications/XAMPP/htdocs/student-registration`
3. Click **Start** next to **Apache**. (MySQL is not needed for this project.)
4. Open a browser and go to: `http://localhost/student-registration/index.html`
5. Fill the form and click **Submit**. `process.php` shows the confirmation page.

Notes
- The project needs internet access the first time, because jQuery loads from a CDN.
  To work fully offline, download `jquery-3.7.1.min.js` and change the `<script src>` line
  in `index.html` to `<script src="jquery-3.7.1.min.js"></script>`.
- Always open the project with `http://localhost/...`, not by double-clicking `index.html`.
  A PHP file cannot run when you open it directly from the file system.

## How to deploy it on cloud hosting

Any hosting plan that supports PHP works, for example free plans from InfinityFree
or paid shared hosting from Hostinger, Namecheap or DigitalOcean App Platform.

1. Create an account and a hosting plan that supports **PHP 7.4 or newer**.
2. Open the control panel (cPanel or the host's File Manager).
3. Open the `public_html` folder (or `htdocs` on some hosts).
4. Upload the four files: `index.html`, `style.css`, `script.js`, `process.php`.
   You can also upload the folder as a ZIP file and extract it there.
5. Set file permissions to `644` for the files and `755` for the folder if needed.
6. Open your domain in the browser, for example `https://yourdomain.com/index.html`
   or `https://yourdomain.com/student-registration/`.
7. Test one valid and one invalid submission.

## What happens when Submit is clicked

1. The user clicks **Submit** in `index.html`.
2. The browser fires the `submit` event of the form.
3. `script.js` (jQuery) runs. It checks every field with `validateField()`.
4. If a field is wrong, `event.preventDefault()` stops the form and an error message
   appears under the field. The form data is not sent to the server.
5. If every field is correct, the browser sends the data to `process.php`
   with `method="post"`.
6. `process.php` reads the data from `$_POST`, cleans it with `clean()`
   (`trim`, `stripslashes`, `htmlspecialchars`) and validates it again with PHP.
7. If PHP finds a problem, it shows the list of errors. If all is correct, it shows
   the confirmation card with the student details. The password is checked but
   never displayed.

## How each file works

### index.html (structure)
- The `<form>` has `action="process.php"` (where to send the data) and `method="post"`
  (how to send it).
- Each input has an `id` (used by CSS and JavaScript), a `name` (used by PHP in `$_POST`)
  and a matching `<label>`.
- Input types are semantic: `type="email"` for email, `type="tel"` for phone,
  `type="date"` for date of birth, `type="password"` for passwords.
- Every field has an empty `<span class="error">` under it. JavaScript writes the
  error message into that span.
- `novalidate` turns off the browser's own popups so our own messages are used.
- The page loads jQuery from a CDN first, then `script.js`.

### style.css (presentation)
- `:root` keeps the colours in one place, with soft purple `#7c5cbf` as the accent.
- `.page` has `max-width: 640px` and `margin: 0 auto` to centre the form.
- `.card` is the white box with a purple top border and a soft shadow.
- `.error` is red small text; `.invalid` adds a red border to a bad field.
- The `@media (max-width: 480px)` block makes the page mobile friendly:
  smaller padding and buttons stacked one below the other.
- The result page reuses these styles plus `.details-table` and `.success-box`.

### script.js (validation)
- Plain JavaScript sets `max` on the date field to today, so a future date cannot be picked.
- jQuery waits for the page with `$(document).ready()`.
- `showError()` writes a message and adds the red border. `clearError()` removes them.
- `validateField()` holds one `if` block for each field: required, email pattern,
  phone pattern, date, gender, USN, course, address length, password length and password match.
- The USN field is changed to capital letters on every key press.
- `$("#registrationForm").on("submit", ...)` checks all fields, stops the form with
  `event.preventDefault()` if anything is wrong, and moves the cursor to the first bad field.
- The reset button clears all the error messages.

### process.php (processing)
- `$_SERVER["REQUEST_METHOD"] !== "POST"` sends a direct visitor back to the form.
- `clean()` cleans each value. `htmlspecialchars()` prevents HTML/JavaScript injection.
- Each value is read with `$_POST["name"] ?? ""` so a missing field does not cause an error.
- The same rules are checked again (a user can turn JavaScript off).
  `filter_var(..., FILTER_VALIDATE_EMAIL)` checks the email, `preg_match` checks the
  phone and name, `DateTime::createFromFormat` checks the date,
  `in_array` checks gender and course against allowed lists, `preg_match` checks the USN.
- USN is stored and shown in capital letters with `strtoupper()`.
- Passwords are compared but never printed and never stored.
- An `if / else` in the HTML part shows either the error list or the success card.

## Viva questions and answers

**1. What is the use of the `action` and `method` attributes in a form?**
`action` says which file receives the data. `method` says how it is sent.
`POST` sends the data inside the request body, so it does not appear in the URL.

**2. Difference between GET and POST?**
GET puts the data in the URL, has a size limit and is not safe for passwords.
POST sends data in the body, has no practical size limit and is better for private data.

**3. Why do we validate on the server when JavaScript already validates?**
JavaScript can be turned off or bypassed. Server validation is the real protection.

**4. What is jQuery?**
A small JavaScript library that makes finding elements and handling events shorter,
for example `$("#email").val()` instead of `document.getElementById("email").value`.

**5. What does `$(document).ready()` do?**
It runs the code only after the page is fully loaded, so all elements exist.

**6. What does `event.preventDefault()` do?**
It stops the browser's default action, here sending the form to the server.

**7. What is `$_POST` in PHP?**
A superglobal array that holds the data sent with the POST method, used as `$_POST["email"]`.

**8. What is sanitization and which functions did we use?**
Cleaning user input before using it. We used `trim()` (remove spaces),
`stripslashes()` (remove backslashes) and `htmlspecialchars()` (stop HTML code from running).

**9. Why is `htmlspecialchars()` important?**
It changes `<` and `>` into safe text, which prevents cross-site scripting (XSS) attacks.

**10. Why is the password not shown on the result page?**
To protect the user. Passwords must stay private; here they are also not stored anywhere.

**11. What does `filter_var($email, FILTER_VALIDATE_EMAIL)` do?**
It returns the email if it is valid, or `false` if the format is wrong.

**12. What is the use of `novalidate` in the form tag?**
It stops the browser's built-in validation popups so our own error messages are shown.

**13. Why can we not open the project by double-clicking index.html?**
PHP runs on a server. The file must be served by Apache (or another PHP server),
so we use `http://localhost/...`.

**14. Why did we put the code in separate files?**
Separation of concerns: structure (HTML), design (CSS), behaviour (JS/jQuery) and
processing (PHP). The code is easier to read, reuse and debug.

**15. Can this project work without a database?**
Yes. The data is only shown in the browser with PHP. A database is needed only when
the details must be stored for later use.

**16. What is a USN?**
University Seat Number. It is the unique number given by the university to each student.
We check that it has exactly 10 letters or digits.

**17. Why is the form divided into sections?**
To make it easy to read and fill. Personal, Educational and Address details are
different groups of information, so each group has its own heading.
