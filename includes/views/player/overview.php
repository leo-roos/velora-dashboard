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

                // if (json?.data?.code == "PLAYER_KICKED") {
                //     console.log(json.message)
                //     createNotification("Player community serviced", "You have community serviced Leo for 7 days.", 1000);
                // }
                
                formEl.reset();
            }

            addDataUpdater(function() {
                account<?= $accountName ?>Form.updateInput("0", playerData.accounts.<?= $accountName ?>);

                account<?= $accountName ?>Form.hasInputsChanged();
            })
        <?php endforeach; ?>
    </script>

    <!-- <?php
    $accounts = [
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

    foreach ($accounts as $key => $value) {
        $accountName = $value["name"];

        renderCard([
            "id" => "account-$accountName",
            "title" => $serverData->accounts->$accountName->label,
            "icon" => "fa-light fa-$value[icon]",
            "inputs" => [
                [
                    "title" => "",
                    "type" => "number",
                    "min" => 0,
                    "default" => $playerData->accounts->$accountName,
                    "data-account" => $accountName
                ]
            ],
        ]);
    }
    ?>
    <script type="module">
        let inputs = [
            document.querySelector(".stat#account-money"),
            document.querySelector(".stat#account-bank"),
            document.querySelector(".stat#account-black_money"),
        ];
        for (let index = 0; index < inputs.length; index++) {
            const inputEl = inputs[index];
            let changeDetected = false;
            const formEl = inputEl.querySelector(".value form");
            const inputsEl = formEl.querySelectorAll(".inputs .input input");
            const saveEl = formEl.querySelector(".save button");
            function checkChange(input) {
                if (input.value == "") {
                    changeDetected = false;
                    input.classList.remove("changes")
                    saveEl.classList.remove("changes")
                    return
                }
                let value;
                if (input.id == "account-money-input") {
                    value = playerData.accounts.money;
                } else if (input.id == "account-bank-input") {
                    value = playerData.accounts.bank;
                } else if (input.id == "account-black_money-input") {
                    value = playerData.accounts.black_money;
                }
                if (input.value != value) {
                    if (!changeDetected) {
                        changeDetected = true;
                        input.classList.add("changes")
                        saveEl.classList.add("changes")
                    }
                } else {
                    changeDetected = false;
                    input.classList.remove("changes")
                    saveEl.classList.remove("changes")
                }
            }
            inputsEl.forEach(input => {
                input.addEventListener("input", function(event) {
                    checkChange(input);
                })
            });
            formEl.addEventListener("submit", async function(event) {
                event.preventDefault();
                if (!changeDetected) return;
                console.log(inputsEl[0].getAttribute("data-account"))
                const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                const response = await fetch(url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        action: "modify-account",
                        playerId: playerData.id,
                        type: inputsEl[0].getAttribute("data-account"),
                        value: inputsEl[0].value,
                    }),
                });
                const text = await response.text();
                console.log("Response body:", text);
                setServerData();
                formEl.reset();
            })

            addDataUpdater(function() {
                inputsEl.forEach(input => {
                    if (input.id == "account-money-input") {
                        input.placeholder = playerData.accounts.money
                    }
                    if (input.id == "account-bank-input") {
                        input.placeholder = playerData.accounts.bank
                    }
                    if (input.id == "account-black_money-input") {
                        input.placeholder = playerData.accounts.black_money
                    }
                    checkChange(input);
                });
            })   
        }
    </script> -->
</div>

<div class="title">Job</div>
<div class="row column-2">
    <!-- <?php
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

    renderCard([
        "id" => "job",
        "title" => "Job",
        "icon" => "fa-light fa-briefcase",
        "inputs" => [
            [
                "title" => "",
                "type" => "select",
                "min" => 0,
                "default" => $playerData->job->name,
                "options" => $jobOptions
            ]
        ],
    ]);

    renderCard([
        "id" => "job-grade",
        "title" => "Job Grade",
        "icon" => "fa-light fa-graduation-cap",
        "inputs" => [
            [
                "title" => "",
                "type" => "select",
                "min" => 0,
                "default" => $playerData->job->grade,
                "options" => $jobGradeOptions
            ]
        ],
    ]); ?> -->

    <!-- <script type="module">
        let inputsJob = [
            document.querySelector(".stat#job"),
            document.querySelector(".stat#job-grade"),
        ];
        const jobInput = inputsJob[0].querySelector("select");
        const jobGradeInput = inputsJob[1].querySelector("select");

        function updateJobSelect() {
            const optionsList = [
                { text: "--Please choose an option--", value: "" },
            ];
            
            for (const job in serverData.jobs) {
                if (!Object.hasOwn(serverData.jobs, job)) continue;
                
                const element = serverData.jobs[job];
                
                optionsList.push(
                    { text: `${element.label} (${element.name})`, value: element.name, selected: element.name == playerData.job.name}
                );
            }

            optionsList.sort((a, b) => a.text.localeCompare(b.text));

            jobInput.innerHTML = "";

            optionsList.forEach((opt) => {
                jobInput.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
            });
        }
        function updateGradeSelect() {
            const inputEl = inputsJob[1];
            const formEl = inputEl.querySelector(".value form");
            const inputsEl = formEl.querySelectorAll(".inputs .input select");

            const optionsList = [
                { text: "--Please choose an option--", value: "" },
            ]
            if (serverData.jobs[jobInput.value]) {
                const job = serverData.jobs[jobInput.value];
                for (const key in job.grades) {
                    if (!Object.hasOwn(job.grades, key)) continue;
                    
                    const grade = job.grades[key];
                    
                    optionsList.push(
                        { 
                            text: `${grade.label} (${grade.grade})`, 
                            value: grade.grade, 
                            selected: playerData.job.name == jobInput.value 
                                ? grade.grade == playerData.job.grade 
                                : grade.grade == 0 
                        }
                    );
                }
            }

            let anySelected = false;
            optionsList.forEach(option => {
                if(option.selected) {
                    anySelected = true;
                }
            });
            if (!anySelected) {
                optionsList[0].selected = true;
            }

            optionsList.sort((a,b) => parseInt(a.value) - parseInt(b.value));

            jobGradeInput.innerHTML = "";

            optionsList.forEach((opt) => {
                jobGradeInput.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
            });
        }

        for (let index = 0; index < inputsJob.length; index++) {
            const inputEl = inputsJob[index];
            let changeDetected = false;
            const formEl = inputEl.querySelector(".value form");
            const inputsEl = formEl.querySelectorAll(".inputs .input select");
            const saveEl = formEl.querySelector(".save button");

            function checkChange() {
                const jobChanged = jobInput.value !== playerData.job.name;
                const gradeChanged = jobChanged || (jobGradeInput.value != playerData.job.grade);

                [[jobInput, jobChanged], [jobGradeInput, gradeChanged]].forEach(([input, changed]) => {
                    const save = input.closest("form").querySelector(".save button");

                    input.classList.toggle("changes", changed);
                    save.classList.toggle("changes", changed);
                });
                if (index == 0) {
                    changeDetected = jobChanged;
                } else {
                    changeDetected = gradeChanged;
                }
            }
            inputsEl.forEach(input => {
                input.addEventListener("change", function(event) {
                    checkChange();
                })

                if (index == 0) {
                    input.addEventListener("change", function(event) {
                        updateGradeSelect();
                    })
                }
                
                formEl.addEventListener("submit", async function(event) {
                    event.preventDefault();
                    checkChange();
                    if (!changeDetected) return;
                    
                    const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                    const response = await fetch(url, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            action: "modify-job",
                            playerId: playerData.id,
                            job: jobInput.value,
                            grade: jobGradeInput.value,
                        }),
                    });
                    const text = await response.text();
                    await setServerData();
                })
            });

            addDataUpdater(function() {
                checkChange();
            })   
        }

        document.addEventListener("DOMContentLoaded", function() {
            updateJobSelect();
            updateGradeSelect();
        })
    </script> -->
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
    <button data-action="revive" class="action">Revive</button>
    <button data-action="heal" class="action">Heal</button>
    <button data-action="armour" class="action">Full armour</button>
    <button class="action">example</button>
    <button class="action">example</button>
    <button class="action">example</button>
</div>

<?php require_once __DIR__ . "/../../forms/index.php"; ?>