
function showInfo(number) {

    var info = document.getElementById("info" + number);

    if (info.style.display === "block") {
        info.style.display = "none";
    }
    else {
        info.style.display = "block";
    }

}
