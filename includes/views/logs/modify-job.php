<div class="row column-1">
    <?php 
    $oldJobData = null;
    $oldJobGrade = null;
    foreach ($serverData->jobs as $key => $value) {
        if ($value->name == $logData->data->oldJobName) {
            $oldJobData = $value;
            foreach ($value->grades as $key => $value) {
                if ($value->grade == $logData->data->oldJobGrade) {
                    $oldJobGrade = $value;
                    break;
                }
            }
            break;
        }
    }
    
    if (isset($oldJobData) && isset($oldJobGrade)) {
        renderCard([
            "title" => "Old Job",
            "icon" => "fa-light fa-briefcase",
            "value" => "$oldJobData->label ($oldJobGrade->label)",
        ]);
    }
    ?>
</div>

<div class="row column-1">
    <?php 
    $newJobData = null;
    $newJobGrade = null;
    foreach ($serverData->jobs as $key => $value) {
        if ($value->name == $logData->data->newJobName) {
            $newJobData = $value;
            foreach ($value->grades as $key => $value) {
                if ($value->grade == $logData->data->newJobGrade) {
                    $newJobGrade = $value;
                    break;
                }
            }
            break;
        }
    }
    
    if (isset($newJobData) && isset($newJobGrade)) {
        renderCard([
            "title" => "New Job",
            "icon" => "fa-light fa-briefcase",
            "value" => "$newJobData->label ($newJobGrade->label)",
        ]);
    }
    ?>
</div>

<script type="module">
    console.log(serverData);
    console.log(logData);
</script>