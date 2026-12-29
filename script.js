/* =========================================================
   Online Student Registration Form - script.js
   Form validation with JavaScript and jQuery.
   The form is sent to process.php only when all checks pass.
   ========================================================= */

/* ---------------------------------------------------------
   Plain JavaScript part
   1. Set today's date as the maximum date of the date field,
      so a future date of birth cannot be selected.
   --------------------------------------------------------- */
var dobField = document.getElementById("dob");
var today = new Date().toISOString().split("T")[0]; // format: YYYY-MM-DD
dobField.setAttribute("max", today);

/* ---------------------------------------------------------
   jQuery part
   Everything inside this function runs after the page is ready.
   --------------------------------------------------------- */
$(document).ready(function () {

    /* Show a message under a field and mark the field red */
    function showError(fieldId, message) {
        $("#" + fieldId + "Error").text(message);
        $("#" + fieldId).addClass("invalid");
    }

    /* Clear the message and the red border of a field */
    function clearError(fieldId) {
        $("#" + fieldId + "Error").text("");
        $("#" + fieldId).removeClass("invalid");
    }

    /* Remove the error of a field as soon as the user types in it.
       jQuery .on() is used for text, email, phone, date and password. */
    $("#fullName, #email, #phone, #dob, #usn, #address, #password, #confirmPassword")
        .on("input", function () {
            clearError($(this).attr("id"));
        });

    /* USN is typed in capital letters only */
    $("#usn").on("input", function () {
        $(this).val($(this).val().toUpperCase());
    });

    /* Remove errors when the user changes the select or the radio buttons */
    $("#course").on("change", function () { clearError("course"); });
    $("input[name='gender']").on("change", function () { clearError("gender"); });

    /* -------------------------------------------------------
       Validate one field. Returns true when the field is valid.
       ------------------------------------------------------- */
    function validateField(fieldId) {
        var value = $.trim($("#" + fieldId).val()); // read value, remove spaces

        /* 1. Full Name: cannot be empty, at least 3 characters, letters only */
        if (fieldId === "fullName") {
            if (value === "") {
                showError(fieldId, "Full name is required.");
                return false;
            }
            if (value.length < 3) {
                showError(fieldId, "Name must have at least 3 characters.");
                return false;
            }
            if (!/^[A-Za-z .]+$/.test(value)) {
                showError(fieldId, "Name can use letters, spaces and dots only.");
                return false;
            }
        }

        /* 2. Email: cannot be empty and must look like name@example.com */
        if (fieldId === "email") {
            if (value === "") {
                showError(fieldId, "Email address is required.");
                return false;
            }
            var emailPattern = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;
            if (!emailPattern.test(value)) {
                showError(fieldId, "Enter a valid email, e.g. name@example.com");
                return false;
            }
        }

        /* 3. Phone: exactly 10 digits, first digit 6 to 9 */
        if (fieldId === "phone") {
            if (value === "") {
                showError(fieldId, "Phone number is required.");
                return false;
            }
            var phonePattern = /^[6-9][0-9]{9}$/;
            if (!phonePattern.test(value)) {
                showError(fieldId, "Phone number must be 10 digits and start with 6-9.");
                return false;
            }
        }

        /* 4. Date of birth: cannot be empty and cannot be a future date */
        if (fieldId === "dob") {
            if (value === "") {
                showError(fieldId, "Date of birth is required.");
                return false;
            }
            if (value > today) {
                showError(fieldId, "Date of birth cannot be in the future.");
                return false;
            }
        }

        /* 5. Gender: one option must be selected */
        if (fieldId === "gender") {
            if ($("input[name='gender']:checked").length === 0) {
                $("#genderError").text("Please select your gender.");
                return false;
            }
        }

        /* 6. USN: cannot be empty, exactly 10 letters or digits */
        if (fieldId === "usn") {
            if (value === "") {
                showError(fieldId, "USN is required.");
                return false;
            }
            if (!/^[A-Z0-9]{10}$/.test(value)) {
                showError(fieldId, "USN must have exactly 10 letters or digits.");
                return false;
            }
        }

        /* 7. Course: one option must be selected */
        if (fieldId === "course") {
            if (value === "") {
                showError(fieldId, "Please select your course.");
                return false;
            }
        }

        /* 8. Address: cannot be empty, at least 10 characters */
        if (fieldId === "address") {
            if (value === "") {
                showError(fieldId, "Address is required.");
                return false;
            }
            if (value.length < 10) {
                showError(fieldId, "Address must have at least 10 characters.");
                return false;
            }
        }

        /* 9. Password: at least 8 characters */
        if (fieldId === "password") {
            if ($("#password").val() === "") {
                showError(fieldId, "Password is required.");
                return false;
            }
            if ($("#password").val().length < 8) {
                showError(fieldId, "Password must have at least 8 characters.");
                return false;
            }
        }

        /* 10. Confirm password: must be equal to the password */
        if (fieldId === "confirmPassword") {
            if ($("#confirmPassword").val() === "") {
                showError(fieldId, "Please confirm your password.");
                return false;
            }
            if ($("#confirmPassword").val() !== $("#password").val()) {
                showError(fieldId, "Password and confirm password do not match.");
                return false;
            }
        }

        clearError(fieldId);
        return true;
    }

    /* -------------------------------------------------------
       Check all fields when the Submit button is clicked.
       ------------------------------------------------------- */
    $("#registrationForm").on("submit", function (event) {

        /* List of all fields to check */
        var fields = [
            "fullName", "email", "phone", "dob", "gender",
            "usn", "course", "address", "password", "confirmPassword"
        ];

        var isValid = true;
        var firstInvalidId = "";

        /* Check every field. Do not stop early, so the user sees all errors. */
        $.each(fields, function (index, fieldId) {
            if (!validateField(fieldId)) {
                isValid = false;
                if (firstInvalidId === "") {
                    firstInvalidId = fieldId;
                }
            }
        });

        /* If any field is invalid, stop the form from being sent to PHP */
        if (!isValid) {
            event.preventDefault();

            /* Move the cursor to the first field with an error */
            if (firstInvalidId === "gender") {
                $("input[name='gender']").first().focus();
            } else {
                $("#" + firstInvalidId).focus();
            }
            return false;
        }

        /* All checks passed: the browser sends the form to process.php */
        return true;
    });

    /* -------------------------------------------------------
       Reset button: clear every error message (form is cleared
       by the browser because the button type is "reset").
       ------------------------------------------------------- */
    $("button[type='reset']").on("click", function () {
        $(".error").text("");
        $(".invalid").removeClass("invalid");
    });

});
