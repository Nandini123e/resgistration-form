
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let name = $("#fullname").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();

        if (name.length < 3) {
            alert("Please enter a name with at least 3 characters.");
            event.preventDefault();
            return;
        }

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        if (!confirm("Are you sure you want to submit the form?")) {
            event.preventDefault();
        }
    });

});
