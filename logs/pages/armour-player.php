<div class="title">Data</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "Old Armour",
        "icon" => "fa-light fa-shield",
        "progress" => round($logData->data->oldArmourPercent),
        "progress_color" => "#004cff",
    ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "New Armour",
        "icon" => "fa-light fa-shield",
        "progress" => round($logData->data->newArmourPercent),
        "progress_color" => "#004cff",
    ]) ?>
</div>