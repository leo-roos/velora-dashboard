<?php require "admin-account/script.php"; ?>
<?php require "ban-player/script.php"; ?>
<?php require "kick-player/script.php"; ?>
<?php require "community-service/script.php"; ?>
<?php require "confirm/script.php"; ?>

<script>
document.querySelectorAll(".page#overview .action").forEach(action => {
    action.addEventListener("click", async () => {
        clearModal();

        let open = true;

        switch (action.dataset.action) {
            case "ban": loadBanForm(); break;
            case "kick": loadKickForm(); break;
            case "community-service": loadCommunityServiceForm(); break;
            case "kill": await killPlayer(); open = false; break;
            case "revive": await revivePlayer(); open = false; break;
            case "heal": await healPlayer(); open = false; break;
            case "armour": await giveArmourPlayer(); open = false; break;
            default: open = false;
        }

        if (open) openModal();
    });
});
</script>