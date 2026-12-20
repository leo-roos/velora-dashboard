<div class="title">
    <div class="left">
        Inventory
    </div>
    <div class="right">
        <input type="reset" form="inventory-form" value="Reset">
        <input type="submit" id="inventory-form-submit" form="inventory-form" value="Save Changes">
    </div>
</div>
<div class="search-inventory-container">
    <input type="text" placeholder="Search..." name="search-inventory-input" id="search-inventory-input">
</div>
<div id="no-content">No items was found with the search: </div>
<form id="inventory-form"></form>
<script>
    let searchInventoryInput = document.querySelector(".page#inventory .search-inventory-container #search-inventory-input")
    let inventoryForm = document.querySelector(".page#inventory form#inventory-form");
    let inventoryFormSubmit = document.querySelector(".page#inventory #inventory-form-submit");
    let noContent = document.querySelector(".page#inventory #no-content");
    let changedDetectedInventory = false;
    function updateInventoryForm() {
        const search = searchInventoryInput.value.toLowerCase();
        [...inventoryForm.children].forEach(child => {
            const input = child.querySelector("input");
            const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
            const isHidden = !(item.name.toLowerCase().includes(search) || item.label.toLowerCase().includes(search));
            child.classList.toggle("hidden", isHidden);
        });

        let counter = 0;
        [...inventoryForm.children].forEach(child => {
            if (!child.classList.contains("hidden")) {
                counter ++;
            }
        });
        
        noContent.classList.toggle("hidden", counter != 0);
        inventoryForm.classList.toggle("hidden", counter == 0);
        if (counter == 0) {
            noContent.innerHTML = `No items was found with the search: "${searchInventoryInput.value}"`;
        }
    }

    inventoryForm.addEventListener("submit", async function(event) {
        event.preventDefault();
        let items = [];
        [...inventoryForm.children].forEach(child => {
            const input = child.querySelector("input");
            const item = input.getAttribute("data-item");
            const isChanged = input.getAttribute("data-changedetected");
            if (isChanged == 1) {
                items.push({
                    name: item,
                    value: input.value
                })
            }
        });
        const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                action: "modify-inventory",
                playerId: playerData.id,
                changed: items,
            }),
        });
        const text = await response.text();
        console.log("Response body:", text);
        await setServerData();
    })

    inventoryForm.addEventListener("reset", async function(event) {
        toggleSaveButtonInventory(false);
    })


    function toggleSaveButtonInventory(value = null) {
        if (value != null) {
            changedDetectedInventory = value; 
        } else {
            changedDetectedInventory = !changedDetectedInventory;
        }
        inventoryFormSubmit.classList.toggle("changes", changedDetectedInventory);
    }

    function addInputsInventory() {
        playerData.inventory.forEach(item => {
            inventoryForm.innerHTML += `
                <div class="item">
                    <label for="inventory-item-${item.name}">${item.label} (${item.name})</label>
                    <input type="number" data-item="${item.name}" value="${item.value}" name="inventory-item-${item.name}" id="inventory-item-${item.name}">
                </div>
            `;
        });

        [...inventoryForm.children]
            .sort((a, b) => a.textContent.localeCompare(b.textContent))
            .forEach(node => inventoryForm.appendChild(node));

        const items = inventoryForm.querySelectorAll(".item");
        for (let index = 0; index < inputs.length; index++) {
            const item = items[index];
            const input = item.querySelector("input");

            item.addEventListener("click", function(event) {
                if (event.target == item) {
                    input.select();
                }
            })

            input.addEventListener("input", function() {
                const value = parseInt(input.value);
                const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
                if (value != item.value && !isNaN(value)) {
                    input.setAttribute("data-changedetected", 1);
                } else {
                    input.setAttribute("data-changedetected", 0);
                }

                let changed = false;
                inputs.forEach(input => {
                    if (input.getAttribute("data-changedetected") == 1) {
                        changed = true;
                    }
                });
                if (changedDetectedInventory != changed) {
                    toggleSaveButtonInventory();
                }
            })
        }
    }
    
    addInputsInventory();
    updateInventoryForm();
    addDataUpdater(function() {
        [...inventoryForm.children].forEach(child => {
            const input = child.querySelector("input");
            const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
            input.placeholder = item.value;
        });
    })

    searchInventoryInput.addEventListener("input", function() {
        updateInventoryForm();
    });
</script>