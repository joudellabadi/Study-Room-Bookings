var roomFilter = document.getElementById("roomFilter");

var rooms = document.querySelectorAll("#roomsTable tr");

// Create Search Input
var roomSearch = document.createElement("input");
roomSearch.type = "text";
roomSearch.placeholder = "Search for a room...";

// Add Search before the table
var roomsTable = document.getElementById("roomsTable");
roomsTable.parentNode.insertBefore(roomSearch, roomsTable);

// Search and Filter Function
function filterRooms() {

    var selectedCapacity = roomFilter.value;
    var searchText = roomSearch.value.toLowerCase();

    rooms.forEach(function(room) {

        var capacity = room.getAttribute("data-capacity");
        var roomDetails = room.textContent.toLowerCase();

        var matchesCapacity =
            selectedCapacity === "all" ||
            capacity === selectedCapacity;

        var matchesSearch =
            roomDetails.includes(searchText);

        if (matchesCapacity && matchesSearch) {
            room.style.display = "";
        } else {
            room.style.display = "none";
        }

    });
}

// Filter Event
roomFilter.addEventListener("change", filterRooms);

// Search Event
roomSearch.addEventListener("input", filterRooms);





