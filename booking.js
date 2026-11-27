
var form = document.getElementById("bookingForm");
var message = document.getElementById("form-message");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    var name = document.getElementById("name").value.trim();
    var studentId = document.getElementById("student-id").value;
    var room = document.getElementById("room").value;
    var date = document.getElementById("date").value;
    var startTime = document.getElementById("start-time").value;
    var endTime = document.getElementById("end-time").value;
    var students = document.getElementById("students").value;

    var errors = [];

    if (name === "") {
        errors.push("Student Name is required.");
    }
    else if (!/^[A-Za-z][A-Za-z\s'-]*$/.test(name)) {
        errors.push("Please enter a valid name.");
    }

    if (studentId === "") {
        errors.push("Student ID is required.");
    }
    else if (!/^[0-9]+$/.test(studentId)) {
        errors.push("Student ID must contain numbers only.");
    }

    if (room === "") {
        errors.push("Please select a study room.");
    }

    var today = new Date();
    var year = today.getFullYear();
    var month = String(today.getMonth() + 1).padStart(2, "0");
    var day = String(today.getDate()).padStart(2, "0");
    var currentDate = year + "-" + month + "-" + day;

    if (date === "") {
        errors.push("Booking Date is required.");
    }
    else if (date < currentDate) {
        errors.push("Booking Date cannot be in the past.");
    }

    if (startTime === "") {
        errors.push("Start Time is required.");
    }

    if (endTime === "") {
        errors.push("End Time is required.");
    }
    else if (startTime !== "" && endTime <= startTime) {
        errors.push("End Time must be after Start Time.");
    }

    if (students === "") {
        errors.push("Number of Students is required.");
    }
    else if (!Number.isInteger(Number(students)) ||
             Number(students) < 1 || Number(students) > 10) {
        errors.push("Number of Students must be between 1 and 10.");
    }

    if (errors.length > 0) {
        message.style.color = "red";
        message.textContent = errors.join(" ");
    }
    else {
        message.style.color = "green";
        message.textContent = "All information is valid!";
    }

});

