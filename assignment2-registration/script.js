$(document).ready(function () {
    $("#studentForm").on("submit", function (event) {
        event.preventDefault();

        const student = {
            "Student Name": $("#studentName").val().trim(),
            "Email": $("#email").val().trim(),
            "Phone Number": $("#phone").val().trim(),
            "Date of Birth": $("#dateOfBirth").val(),
            "Gender": $("#gender").val(),
            "Course": $("#course").val().trim(),
            "College Name": $("#college").val().trim()
        };

        $("#message").text("");
        $("#registrationDetails").empty();

        for (const value of Object.values(student)) {
            if (!value) {
                $("#message").text("Please fill in all fields.");
                return;
            }
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(student.Email)) {
            $("#message").text("Please enter a valid email address.");
            return;
        }

        const details = $("<div>");
        details.append($("<h2>").text("Registration Details"));

        for (const [label, value] of Object.entries(student)) {
            details.append($("<p>").text(label + ": " + value));
        }

        $("#registrationDetails").append(details);
    });
});
