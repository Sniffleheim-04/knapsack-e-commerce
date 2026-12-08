function addField() {
    const container = document.getElementById("search-fields");

    const wrapper = document.createElement("div");
    wrapper.className = "search-field input-group mb-2";

    // Input group prefix
    const prefix = document.createElement("span");
    prefix.className = "input-group-text bg-light";
    prefix.textContent = "#";

    // Text input
    const input = document.createElement("input");
    input.type = "text";
    input.name = "search[]";
    input.placeholder = "Enter another search term";
    input.className = "form-control";
    input.required = true;

    // Remove button
    const removeButton = document.createElement("button");
    removeButton.type = "button";
    removeButton.className = "btn btn-outline-danger";
    removeButton.textContent = "Remove";

    removeButton.onclick = function () {
        removeField(this);
    };

    // Append elements
    wrapper.appendChild(prefix);
    wrapper.appendChild(input);
    wrapper.appendChild(removeButton);

    container.appendChild(wrapper);
}

function removeField(button) {
    const container = document.getElementById("search-fields");

    // Keep at least one input field
    if (container.children.length > 1) {
        button.parentElement.remove();
    } else {
        button.parentElement.getElementById("input").value = "";
    }
}

function resetField(button) {
    document.getElementById("budget-field").value = "";
}