<div class="row column-1">
    <?php renderCard([
        "title" => "Account",
        "icon" => "fa-light fa-building-columns",
        "value" => $serverData->moneyAccounts->{$logData->data->accountName}->label,
    ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "Old Account Money",
        "icon" => "fa-light fa-dollar-sign",
        "value" => $logData->data->oldValue,
    ]) ?>
</div>

<div class="row column-1">
    <?php renderCard([
        "title" => "New Account Money",
        "icon" => "fa-light fa-dollar-sign",
        "value" => $logData->data->newValue,
    ]) ?>
</div>

<div class="row column-1">
    <?php
    $diffValue = $logData->data->newValue - $logData->data->oldValue;
    renderCard([
        "id" => "account-difference",
        "title" => "Account Difference",
        "icon" => "fa-light fa-not-equal",
        "value" => $diffValue,
        "class" => $diffValue < 0 ? "negative" : "positive"
    ]) ?>
</div>