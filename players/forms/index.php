<?php require "ban/script.php"; ?>
<?php require "kick/script.php"; ?>
<?php require "community-service/script.php"; ?>

<script>
document.querySelectorAll(".page#overview .action").forEach(action => {
    action.addEventListener("click", () => {
        clearModal();

        if (action.dataset.action === "ban") loadBanForm();
        if (action.dataset.action === "kick") loadKickForm();
        if (action.dataset.action === "community-service") loadCommunityServiceForm();
    
        openModal();
    });
});
</script>