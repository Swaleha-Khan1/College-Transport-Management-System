// Ask before deleting
function confirmDelete(item) {
    return confirm("Are you sure you want to delete this " + item + "?");
}

// Driver form validation
function validateDriver(form) {
    var phone = form.phone.value.trim();
    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Phone number must be exactly 10 digits.");
        form.phone.focus();
        return false;
    }
    return true;
}

// Bus form validation
function validateBus(form) {
    var capacity = parseInt(form.capacity.value, 10);
    if (isNaN(capacity) || capacity < 1 || capacity > 100) {
        alert("Capacity must be a number between 1 and 100.");
        form.capacity.focus();
        return false;
    }
    return true;
}

// Route form validation
function validateRoute(form) {
    var fare = parseFloat(form.fare.value);
    if (isNaN(fare) || fare <= 0) {
        alert("Fare must be greater than 0.");
        form.fare.focus();
        return false;
    }
    if (form.stops.value.trim().split(",").length < 2) {
        alert("Enter at least 2 stops, separated by commas.");
        form.stops.focus();
        return false;
    }
    return true;
}

// Live search: hides table rows that don't match what is typed
function filterTable(inputId, tableId) {
    var filter = document.getElementById(inputId).value.toLowerCase();
    var rows = document.getElementById(tableId).getElementsByTagName("tr");
    for (var i = 1; i < rows.length; i++) { // row 0 is the header
        var text = rows[i].textContent.toLowerCase();
        rows[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
    }
}

// Ask before applying for a bus pass
function confirmApply(routeName) {
    return confirm("Apply for a bus pass on route: " + routeName + "?");
}

// Ask before approving or rejecting a pass
function confirmPass(action, student) {
    return confirm("Are you sure you want to " + action + " the pass for " + student + "?");
}