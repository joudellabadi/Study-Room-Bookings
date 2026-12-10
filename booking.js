const form = document.getElementById("bookingForm");
const message = document.getElementById("form-message");

function checkBooking(submitBooking) {

    let room = document.getElementById("room").value;
    let date = document.getElementById("date").value;
    let start = document.getElementById("start-time").value;
    let end = document.getElementById("end-time").value;
    let students = document.getElementById("students").value;

    let errors = [];

    let today = new Date();

    let currentDate = today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    if (room === "") {
        errors.push("Please select a room.");
    }

    if (date === "" || date < currentDate) {
        errors.push("Please select a valid date.");
    }

    if (start === "" || end === "") {
        errors.push("Please enter start and end time.");
    } else if (end <= start) {
        errors.push("End time must be after start time.");
    }

    if (students === "" ||
        !Number.isInteger(Number(students)) ||
        students < 1 || students > 10) {

        errors.push("Number of students must be between 1 and 10.");
    }

    if (errors.length > 0) {

        message.style.color = "red";
        message.textContent = errors.join(" ");

        return;
    }

    let url = "check_availability.php?room=" + room +
              "&date=" + date +
              "&start=" + start +
              "&end=" + end +
              "&students=" + students;

    fetch(url)

    .then(function(response) {

        if (!response.ok) {
            throw new Error("Request failed");
        }

        return response.text();
    })

    .then(function(result) {

        if (document.getElementById("room").value !== room ||
            document.getElementById("date").value !== date ||
            document.getElementById("start-time").value !== start ||
            document.getElementById("end-time").value !== end ||
            document.getElementById("students").value !== students) {

            return;
        }

        if (result.trim() === "Available") {

            message.style.color = "green";
            message.textContent = "Room is available!";

            if (submitBooking) {
                form.submit();
            }

        } else {

            message.style.color = "red";
            message.textContent = result;
        }
    })

    .catch(function() {

        message.style.color = "red";
        message.textContent = "Unable to check availability.";

    });
}

// Check before submitting
form.addEventListener("submit", function(event) {

    event.preventDefault();

    checkBooking(true);
});

// Check availability when fields change
form.addEventListener("change", function() {

    let room = document.getElementById("room").value;
    let date = document.getElementById("date").value;
    let start = document.getElementById("start-time").value;
    let end = document.getElementById("end-time").value;
    let students = document.getElementById("students").value;

    if (room && date && start && end && students) {

        checkBooking(false);

    } else {

        message.textContent = "";
    }
});

// Clear messages
form.addEventListener("reset", function() {

    message.textContent = "";
});
