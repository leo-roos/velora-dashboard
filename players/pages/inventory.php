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
<script type="module">
    let searchInventoryInput = document.querySelector(".page#inventory .search-inventory-container #search-inventory-input")
    let inventoryForm = document.querySelector(".page#inventory form#inventory-form");
    let inventoryFormSubmit = document.querySelector(".page#inventory #inventory-form-submit");
    let noContent = document.querySelector(".page#inventory #no-content");
    let changedDetectedInventory = false;

    let playerItems;

    function setPlayerItems() {
        playerItems = Object.fromEntries(
            Object.entries(serverData.items).map(([key, item]) => [key, 0])
        );
        
        for (const key in playerData.inventory) {
            if (!Object.hasOwn(playerData.inventory, key)) continue;
            
            const element = playerData.inventory[key];
            
            playerItems[key] = element;
        }
    }

    setPlayerItems();

    function updateInventoryForm() {
        const search = searchInventoryInput.value.toLowerCase();
        [...inventoryForm.children].forEach(child => {
            const input = child.querySelector("input");
            const itemData = serverData.items[input.getAttribute("data-item")];
            const isHidden = !(itemData.name.toLowerCase().includes(search) || itemData.label.toLowerCase().includes(search));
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

        if (items.length == 0) {
            createNotification("Cannot send action", "You have not updated any items.", 3000);
            return
        }

        const actionData = {
            playerId: playerData.id,
            changed: items,
        }
        const json = await sendAction("modify-inventory", actionData);
        console.log("Response body:", json);

        if (json.data.code == "PLAYER_INVENTORY_MODIFIED") {
            console.log(json.message)
            createNotification("Player inventory modified", `You have updated ${playerData.name}'s inventory.`, 3000);
        }
        await setServerData();
        
        inventoryForm.reset();
    })

    inventoryForm.addEventListener("reset", async function(event) {
        toggleSaveButtonInventory(false);
    })

    function checkChanges() {
        const items = inventoryForm.querySelectorAll(".item");
        for (let index = 0; index < items.length; index++) {
            const item = items[index];
            const input = item.querySelector("input");
            const value = parseInt(input.value);
            const itemCount = playerItems[input.getAttribute("data-item")];
            if (value != itemCount && !isNaN(value)) {
                input.setAttribute("data-changedetected", 1);
            } else {
                input.setAttribute("data-changedetected", 0);
            }
            input.classList.toggle("changes", value != itemCount && !isNaN(value))

            let changed = false;
            items.forEach(item => {
                const input = item.querySelector("input");
                if (input.getAttribute("data-changedetected") == 1) {
                    changed = true;
                }
            });
            
            if (changedDetectedInventory != changed) {
                toggleSaveButtonInventory();
            }
        }
    }

    function toggleSaveButtonInventory(value = null) {
        if (value != null) {
            changedDetectedInventory = value; 
        } else {
            changedDetectedInventory = !changedDetectedInventory;
        }
        inventoryFormSubmit.classList.toggle("changes", changedDetectedInventory);
        if(value == false) {
            const items = inventoryForm.querySelectorAll(".item");
            for (let index = 0; index < items.length; index++) {
                const item = items[index];
                const input = item.querySelector("input");
                input.classList.remove("changes");
            }
        }
    }

    function addInputsInventory() {
        for (const item in playerItems) {
            if (!Object.hasOwn(playerItems, item)) continue;
            
            const value = playerItems[item];
            const itemData = serverData.items[item];
            inventoryForm.innerHTML += `
                <div class="item">
                    <label for="inventory-item-${itemData.name}">${itemData.label} (${itemData.name})</label>
                    <input type="number" data-item="${itemData.name}" value="${value}" name="inventory-item-${itemData.name}" id="inventory-item-${itemData.name}">
                </div>
            `;
        }

        [...inventoryForm.children]
            .sort((a, b) => a.textContent.localeCompare(b.textContent))
            .forEach(node => inventoryForm.appendChild(node));

        const items = inventoryForm.querySelectorAll(".item");
        for (let index = 0; index < items.length; index++) {
            const item = items[index];
            const input = item.querySelector("input");

            item.addEventListener("click", function(event) {
                if (event.target == item) {
                    input.select();
                }
            })

            input.addEventListener("input", function() {
                checkChanges();
            })
        }
    }
    
    addInputsInventory();
    updateInventoryForm();
    addDataUpdater(function() {
        setPlayerItems();

        [...inventoryForm.children].forEach(child => {
            const input = child.querySelector("input");
            const item = playerItems[input.getAttribute("data-item")];
            input.defaultValue = item;
            input.placeholder = item;
        });
    })

    searchInventoryInput.addEventListener("input", function() {
        updateInventoryForm();
    });
</script>