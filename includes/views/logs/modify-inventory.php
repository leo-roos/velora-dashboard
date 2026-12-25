<script type="module">
    console.log(logData)
</script>

<div class="row column-1">
    <?php
        $itemsModified = [];
        foreach ($logData->data->itemsModified as $key => $value) {
            array_push($itemsModified, $serverData->items->{$value->itemName}->label . ", $value->oldAmount -> $value->newAmount");
        }
        renderScrollCard([
            "id" => "modified-items",
            "title" => "Items modified",
            "icon" => "fa-light fa-boxes-stacked",
            "items" => $itemsModified,
            "class" => "no-pointer"
        ]);
    ?>
</div>