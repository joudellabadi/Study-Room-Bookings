// Get the bookings table
var bookingsTable = document.querySelector(".table-section table");

// Get existing bookings
var bookingRows = Array.from(
    bookingsTable.querySelectorAll("tr")
).slice(1);

// Add Action column
var headerRow = bookingsTable.querySelector("tr");

var actionHeader = document.createElement("th");
actionHeader.textContent = "Action";
headerRow.appendChild(actionHeader);

// Add Cancel button to each booking
bookingRows.forEach(function(row, index) {

    var actionCell = document.createElement("td");

    var cancelButton = document.createElement("button");
    cancelButton.textContent = "Cancel";
    cancelButton.className = "cancel-btn";

    actionCell.appendChild(cancelButton);
    row.appendChild(actionCell);

});

// Cancel booking
bookingsTable.addEventListener("click", function(event) {

    if (event.target.classList.contains("cancel-btn")) {

        var row = event.target.closest("tr");

        row.remove();

        alert("Booking cancelled successfully!");

    }
});

});
