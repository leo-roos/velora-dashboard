<div class="title">Data</div>
<div class="row column-1">
    <?php renderCard([
        "id" => "health-old-status",
        "title" => "Old Health",
        "icon" => "fa-light fa-heart",
        "progress" => $logData->data->oldHealthPercent,
        "progress_color" => "#ff0000",
    ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
        "id" => "health-old-status",
        "title" => "New Health",
        "icon" => "fa-light fa-heart",
        "progress" => $logData->data->newHealthPercent,
        "progress_color" => "#ff0000",
    ]) ?>
</div>