<div class="title">Identifiers</div>
<div class="player-identifiers">
    <?php foreach ($playerData->identifiers as $key => $value): ?>
        <div class="identifier">
            <button class="copy"><i class="fa-solid fa-copy"></i></button>
            <div class="value"><?= $value ?></div>
        </div>
    <?php endforeach; ?>
    <button id="copy-all">Copy alll</button>
</div>

<script>
    const playerIdentifiersEl = document.querySelector(".player-identifiers");
    playerIdentifiersEl.innerHTML = "";

    let allText = "";
    for (const key in playerData.identifiers) {
        if (!Object.hasOwn(playerData.identifiers, key)) continue;
        
        const value = playerData.identifiers[key];
        
        const element = `
            <div class="identifier">
                <button class="copy"><i class="fa-solid fa-copy"></i></button>
                <div class="value">${value}</div>
            </div>
        `;
        allText += `${value}\n`;
        playerIdentifiersEl.insertAdjacentHTML("beforeend", element);
        const el = playerIdentifiersEl.lastElementChild;
        const copyBtn = el.querySelector("button.copy");
        copyBtn.addEventListener("click", async function() {
            await navigator.clipboard.writeText(value);
            createNotification("Copied to clipboard", "You have copied the identifier", 2000)
        })
    }
    
    playerIdentifiersEl.innerHTML += `<button id="copy-all">Copy alll</button>`;
    const copyAllBtn = playerIdentifiersEl.lastElementChild;
    copyAllBtn.addEventListener("click", async function() {
        await navigator.clipboard.writeText(allText);
        createNotification("Copied to clipboard", "You have copied the identifier", 2000)
    })
</script>