var roomFilter = document.getElementById("roomFilter");

var rooms = document.querySelectorAll("#roomsTable tr");

roomFilter.addEventListener("change", function() {

    var selectedCapacity = roomFilter.value;

    rooms.forEach(function(room) {

        var capacity = room.getAttribute("data-capacity");

        if (selectedCapacity === "all" || capacity === selectedCapacity) {
            room.style.display = "";
        }
        else {
            room.style.display = "none";
        }

    });

});
