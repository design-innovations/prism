function result(str) { // str gets the textfield value as an argument
    if (str.length == 0) {
        document.getElementById("txtHint").innerHTML = "";
        return; // exit function and dont request anything if the textfield is empty
    } else {
        var xmlhttp = new XMLHttpRequest(); // create the main object
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) { // data is ready
                document.getElementById("txtHint").innerHTML = xmlhttp.responseText; // txtHint div now displays the data received by the request
            }
        };
        xmlhttp.open("GET", "search.php?x=" + str, true); // open the data, receiving through GET - append the textfield value to the url for use in search.php
        xmlhttp.send(); // send the request using NULL for cross browser support
    }
}
