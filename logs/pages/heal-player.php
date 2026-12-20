<div class="title">Data</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "Old Health",
        "icon" => "fa-light fa-heart",
        "progress" => round($logData->data->oldHealthPercent),
        "progress_color" => "#ff0000",
    ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "New Health",
        "icon" => "fa-light fa-heart",
        "progress" => round($logData->data->newHealthPercent),
        "progress_color" => "#ff0000",
    ]) ?>
</div>