<div class="title">Status</div>
<div class="row column-1">
    <?php renderCard([
        "id" => "health-status",
        "title" => "Health",
        "icon" => "fa-light fa-heart",
        "progress" => ($playerData->health/$playerData->max_health)*100,
        "progress_color" => "#ff0000",
    ]) ?>

    <script>
        const healthStatus = document.querySelector(".stat#health-status");
        const healthStatusValue = healthStatus.querySelector(".value");
        const healthStatusText = healthStatusValue.querySelector(".text");
        const healthStatusBar = healthStatusValue.querySelector(".bar .progress");
        addDataUpdater(function() {
            let health = Math.round((playerData.health/playerData.max_health)*100);
            healthStatusText.textContent = `${health}%`;
            healthStatusBar.style.width = `${health}%`;
        })
    </script>
</div>
<div class="row column-1">
    <?php renderCard([
        "id" => "armour-status",
        "title" => "Armour",
        "icon" => "fa-light fa-shield",
        "progress" => ($playerData->health/$playerData->max_health)*100,
        "progress_color" => "#004cff",
    ]) ?>

    <script>
        const armourStatus = document.querySelector(".stat#armour-status");
        const armourStatusValue = armourStatus.querySelector(".value");
        const armourStatusText = armourStatusValue.querySelector(".text");
        const armourStatusBar = armourStatusValue.querySelector(".bar .progress");
        addDataUpdater(function() {
            let armour = Math.round((playerData.health/playerData.max_health)*100);
            armourStatusText.textContent = `${armour}%`;
            armourStatusBar.style.width = `${armour}%`;
        })
    </script>
</div>

<div class="title">Player Accounts</div>
<div class="row column-3">
    <?php
        $accountInputs = [
            [
                "name" => "money",
                "icon" => "wallet",
            ],
            [
                "name" => "bank",
                "icon" => "bank",
            ],
            [
                "name" => "black_money",
                "icon" => "wallet",
            ],
        ];
        foreach ($accountInputs as $key => $value) {
            $accountName = $value["name"];
            renderCard([
                "id" => "account$value[name]",
                "title" => $serverData->accounts->$accountName->label,
                "icon" => "fa-light fa-$value[icon]",
                "inputs" => [
                    [
                        "type" => "number",
                        "min" => 0,
                        "placeholder" => $playerData->accounts->$accountName,
                        "data-account" => $accountName
                    ],
                ],
            ]);
        }
    ?>

    <script>
        <?php foreach ($accountInputs as $key => $value): ?>
            <?php $accountName = $value["name"]; ?>

            async function submitAccount<?= $accountName ?>Form(data, formEl) {
                const actionData = {
                    playerId: playerData.id,
                    type: "<?= $accountName ?>",
                    value: data["account<?= $accountName ?>-0"],
                }
                const json = await sendAction("modify-account", actionData);
                console.log("Response body:", json);

                if (json?.data?.code == "PLAYER_MONEY_MODIFIED") {
                    createNotification("Player money modified", `You modified ${playerData.name}'s money.`, 3000);
                }

                formEl.reset();
            }

            addDataUpdater(function() {
                account<?= $accountName ?>Form.updateInput("0", playerData.accounts.<?= $accountName ?>);

                account<?= $accountName ?>Form.hasInputsChanged();
            })
        <?php endforeach; ?>
    </script>
</div>

<div class="title">Job</div>
<div class="row column-2">
    <?php
    $jobOptions = [];
    $jobGradeOptions = [];

    foreach ($serverData->jobs as $key => $value) {
        $jobOptions[$value->name] = [
            "label" => "$value->label ($value->name)",
            "default" => $playerData->job->name == $value->name ? true : false,
        ];
        if ($playerData->job->name == $value->name) {
            foreach ($value->grades as $key2 => $value2) {
                $jobGradeOptions[$value2->grade] = [
                    "label" => "$value2->label ($value2->grade)",
                    "default" => $playerData->job->grade == $value2->grade ? true : false,
                ];
            }
        }
    }

    uasort($jobOptions, fn($a, $b) => strnatcasecmp($a["label"], $b["label"]));
    ksort($jobGradeOptions);

    renderCard([
        "id" => "job",
        "title" => "Job",
        "icon" => "fa-light fa-briefcase",
        "inputs" => [
            [
                "type" => "select",
                "default" => $playerData->job->name,
                "options" => $jobOptions
            ]
        ],
    ]);

    renderCard([
        "id" => "jobGrade",
        "title" => "Job Grade",
        "icon" => "fa-light fa-graduation-cap",
        "inputs" => [
            [
                "type" => "select",
                "default" => $playerData->job->grade,
                "options" => $jobGradeOptions
            ]
        ],
    ]); ?>

    <script>
        const getJobOptions = (jobName) => {
            const optionsList = [
                { text: "--Please choose an option--", value: "" },
            ];
            
            for (const job in serverData.jobs) {
                if (!Object.hasOwn(serverData.jobs, job)) continue;
                
                const element = serverData.jobs[job];
                
                optionsList.push(
                    { text: `${element.label} (${element.name})`, value: element.name, selected: element.name == (jobName || playerData.job.name)}
                );
            }

            return optionsList;
        }
        const getJobGradeOptions = (jobName) => {
            const optionsList = [
                { text: "--Please choose an option--", value: "" },
            ];
            
            if (serverData.jobs[jobName]) {
                const job = serverData.jobs[jobName];
                for (const key in job.grades) {
                    if (!Object.hasOwn(job.grades, key)) continue;
                    
                    const grade = job.grades[key];
                    
                    optionsList.push(
                        { 
                            text: `${grade.label} (${grade.grade})`, 
                            value: grade.grade, 
                            selected: playerData.job.name == jobName 
                                ? grade.grade == playerData.job.grade 
                                : grade.grade == 0 
                        }
                    );
                }
            }

            return optionsList;
        }

        jobForm.valueUpdated = (input) => {
            const optionsList = getJobGradeOptions(input.value);
            jobGradeForm.updateInput("0", optionsList);
        }
        const jobInputEl = jobForm.inputEls[0];
        const jobGradeInputEl = jobGradeForm.inputEls[0];
        jobForm.isValid = (input) => {
            return jobInputEl.value != playerData.job.name;
        }
        jobGradeForm.isValid = (input) => {
            if (jobInputEl.value != playerData.job.name) {
                return true;
            }
            if (input.value != playerData.job.grade) {
                return true;
            }
            return false;
        }

        const submitForm = async (data, formEl) => {
            const actionData = {
                playerId: playerData.id,
                job: jobInputEl.value,
                grade: jobGradeInputEl.value,
            }
            const json = await sendAction("modify-job", actionData);
            console.log("Response body:", json);

            if (json?.data?.code == "PLAYER_JOB_MODIFIED") {
                createNotification("Player job modified", `You modified ${playerData.name}'s job.`, 3000);
            }
        }

        function submitJobForm(data, formEl) {
            submitForm(data, formEl);
        }
        function submitJobGradeForm(data, formEl) {
            submitForm(data, formEl);
        }

        addDataUpdater(function() {
            jobForm.hasInputsChanged();
            jobGradeForm.hasInputsChanged();
        })
    </script>
</div>

<div class="title">Quick Actions</div>
<div class="row column-6">
    <button data-action="ban" class="action">Ban</button>
    <button data-action="kick" class="action">Kick</button>
    <button data-action="community-service" class="action">Community Service</button>
    <button class="action"></button>
    <button class="action"></button>
    <button class="action"></button>
</div>
<div class="row column-6">
    <button data-action="kill" class="action">Kill</button>
    <button data-action="revive" class="action">Revive</button>
    <button data-action="heal" class="action">Heal</button>
    <button data-action="armour" class="action">Full armour</button>
    <button class="action">example</button>
    <button class="action">example</button>
</div>

<?php require_once __DIR__ . "/../../forms/index.php"; ?>