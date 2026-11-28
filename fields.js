function addField() {
    const container = document.getElementById("search-fields");

    const wrapper = document.createElement("div");
    wrapper.className = "search-field";

    const input = document.createElement("input");
    input.type = "text";
    input.name = "search[]";
    input.placeholder = "Enter another search term";
    input.required = true;
    input.id = "input";

    const removeButton = document.createElement("button");
    removeButton.type = "button";
    removeButton.textContent = "Remove";
    removeButton.onclick = function () {
        removeField(this);
    };

    wrapper.appendChild(input);
    wrapper.appendChild(removeButton);

    container.appendChild(wrapper);
}

function removeField(button) {
    const container = document.getElementById("search-fields");

    // Keep at least one input field
    if (container.children.length > 2) {
        button.parentElement.remove();
    } else {
        button.parentElement.getElementById("input").value = "";
    }
}

function resetField(button) {
    document.getElementById("budget-field").value = "";
}