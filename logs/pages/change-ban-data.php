<?php if (isset($logData->data->oldBanReason) && isset($logData->data->newBanReason)): ?>
<div class="row column-1">
    <?php renderCard([
                "id" => "old-ban-reason",
                "title" => "Old Ban Reason",
                "icon" => "fa-light fa-text",
            ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
                "id" => "new-ban-reason",
                "title" => "New Ban Reason",
                "icon" => "fa-light fa-text",
            ]) ?>
</div>

<script type="module">
const oldBanReasonValueEl = document.querySelector(".stat#old-ban-reason .value")
const newBanReasonValueEl = document.querySelector(".stat#new-ban-reason .value")
oldBanReasonValueEl.textContent = logData.data.oldBanReason
newBanReasonValueEl.textContent = logData.data.newBanReason
</script>
<?php endif; ?>

<?php if (isset($logData->data->oldBanDate) && isset($logData->data->newBanDate)): ?>
<div class="row column-1">
    <?php renderCard([
            "id" => "old-ban-expiry",
            "title" => "Old Ban Expiry",
            "icon" => "fa-light fa-calendar",
        ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
            "id" => "new-ban-expiry",
            "title" => "New Ban Expiry",
            "icon" => "fa-light fa-calendar",
        ]) ?>
</div>

<script type="module">
const oldBannedTillDate = new Date(logData.data.oldBanDate * 1000);
const newBannedTillDate = new Date(logData.data.newBanDate * 1000);

function updateBanExpiry(id, date) {
    const el = document.querySelector(`.stat#${id} .value`);

    const {
        timeLeftLabel,
        timeHasPassed
    } = getTimeLeftLabel(date);

    el.textContent = timeHasPassed ?
        `${formatDateToString(date)} (~ ${timeLeftLabel} ago)` :
        `${formatDateToString(date)} (in ~ ${timeLeftLabel})`;
}

updateBanExpiry("old-ban-expiry", oldBannedTillDate);
updateBanExpiry("new-ban-expiry", newBannedTillDate);
</script>
<?php endif; ?>

<?php if (isset($logData->data->oldBanActive) && isset($logData->data->newBanActive)): ?>
<div class="row column-1">
    <?php renderCard([
            "id" => "old-ban-status",
            "title" => "Old Ban Status",
            "icon" => "fa-light fa-wave-pulse",
            "value" => ($logData->data->oldBanActive == 1 ? "Activated" : "De-Activated") . " Ban"
        ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
            "id" => "new-ban-status",
            "title" => "New Ban Status",
            "icon" => "fa-light fa-wave-pulse",
            "value" => ($logData->data->newBanActive == 1 ? "Activated" : "De-Activated") . " Ban"
        ]) ?>
</div>
<?php endif; ?>

<div class="row column-1">
    <a id="go-to-ban-log" href="http://"></a>
</div>
<script type="module">
const goToBanLogEl = document.querySelector("a#go-to-ban-log");
const banData = serverData.bans.find(ban => ban.id == logData.data.banId);
if (!banData) {
    goToBanLogEl.remove();
}
goToBanLogEl.outerHTML = `<a class="button" href="./${banData.action_id}" class="item">Go to Ban log</a>`;
</script>