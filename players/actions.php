<script>
async function killPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("kill-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_KILLED") {
        createNotification("Player killed", `You have killed ${playerData.name}.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_DEAD") {
        createNotification("Player already dead", `${playerData.name} is already dead!`, 3000);
    }
}

async function revivePlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("revive-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_REVIVED") {
        createNotification("Player revived", `You have revived ${playerData.name}.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_ALIVE") {
        createNotification("Player already alive", `${playerData.name} is already alive!`, 3000);
    }
}

async function healPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("heal-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_HEALED") {
        createNotification("Player healed", `You have healed ${playerData.name}.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_HEALED") {
        createNotification("Player already healed", `${playerData.name} already has max health!`, 3000);
    }
}

async function giveArmourPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("armour-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_GIVEN_ARMOUR") {
        createNotification("Player given armour", `You have given ${playerData.name} full armour.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_GIVEN_ARMOUR") {
        createNotification("Player already has max", `${playerData.name} already has max armour!`, 3000);
    }
}
</script>