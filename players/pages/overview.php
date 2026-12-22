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
    <?php renderCard([
        "id" => "account-cash",
        "title" => "Cash",
        "icon" => "fa-light fa-wallet",
        "inputs" => [
            [
                "title" => "",
                "type" => "number",
                "min" => 0,
                "default" => $playerData->accounts->money->value,
                "data-account" => "money"
            ]
        ],
    ]) ?>
    <?php renderCard([
        "id" => "account-bank",
        "title" => "Bank",
        "icon" => "fa-light fa-bank",
        "inputs" => [
            [
                "title" => "",
                "type" => "number",
                "min" => 0,
                "default" => $playerData->accounts->bank->value,
                "data-account" => "bank"
            ]
        ],
    ]) ?>
    <?php renderCard([
        "id" => "account-black_money",
        "title" => "Dirty Money",
        "icon" => "fa-light fa-wallet",
        "inputs" => [
            [
                "title" => "",
                "type" => "number",
                "min" => 0,
                "default" => $playerData->accounts->black_money->value,
                "data-account" => "black_money"
            ]
        ],
    ]) ?>
    <script>
        let inputs = [
            document.querySelector(".stat#account-cash"),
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
                if (input.id == "account-cash-input") {
                    value = playerData.accounts.money.value;
                } else if (input.id == "account-bank-input") {
                    value = playerData.accounts.bank.value;
                } else if (input.id == "account-black_money-input") {
                    value = playerData.accounts.black_money.value;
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
                    if (input.id == "account-cash-input") {
                        input.placeholder = playerData.accounts.money.value
                    }
                    if (input.id == "account-bank-input") {
                        input.placeholder = playerData.accounts.bank.value
                    }
                    if (input.id == "account-black_money-input") {
                        input.placeholder = playerData.accounts.black_money.value
                    }
                    checkChange(input);
                });
            })   
        }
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
    ]); ?>

    <script>
        let inputsJob = [
            document.querySelector(".stat#job"),
            document.querySelector(".stat#job-grade"),
        ];
        const jobInput = inputsJob[0].querySelector("select");
        const jobGradeInput = inputsJob[1].querySelector("select");

        for (let index = 0; index < inputsJob.length; index++) {
            const inputEl = inputsJob[index];
            let changeDetected = false;
            const formEl = inputEl.querySelector(".value form");
            const inputsEl = formEl.querySelectorAll(".inputs .input select");
            const saveEl = formEl.querySelector(".save button");
            function checkChange() {
                const jobChanged = jobInput.value !== playerData.job.name;
                const gradeChanged = jobGradeInput.value != playerData.job.grade || jobChanged;

                [[jobInput, jobChanged], [jobGradeInput, gradeChanged]].forEach(([input, changed]) => {
                    const save = input.closest("form").querySelector(".save button");

                    input.classList.toggle("changes", changed);
                    save.classList.toggle("changes", changed);
                });
                changeDetected = jobChanged && gradeChanged;
            }
            inputsEl.forEach(input => {
                input.addEventListener("change", function(event) {
                    checkChange();
                })

                if (index == 0) {
                    input.addEventListener("change", function(event) {
                        const inputEl = inputsJob[1];
                        const formEl = inputEl.querySelector(".value form");
                        const inputsEl = formEl.querySelectorAll(".inputs .input select");

                        const optionsList = [
                            { text: "--Please choose an option--", value: "" },
                        ];
                        for (let index = 0; index < serverData.jobs.length; index++) {
                            const job = serverData.jobs[index];
                            if (job.name == input.value) {
                                for (let index2 = 0; index2 < job.grades.length; index2++) {
                                    const grade = job.grades[index2];
                                    optionsList.push(
                                        { text: `${grade.label} (${grade.grade})`, value: grade.grade, selected: grade.grade == 0}
                                    );
                                }
                            }
                        }

                        optionsList.sort((a,b) => a.value - b.value);

                        inputsEl.forEach((select) => {
                            select.innerHTML = "";

                            optionsList.forEach((opt) => {
                                select.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
                            });
                        });
                    })
                }
                
                formEl.addEventListener("submit", async function(event) {
                    event.preventDefault();
                    checkChange();
                    if (!changeDetected) return;

                    const jobInput = inputsJob[0].querySelector(".value form .inputs .input select");
                    const jobGradeInput = inputsJob[1].querySelector(".value form .inputs .input select");
                    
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
                    console.log("Response body:", text);
                    await setServerData();

                    inputsEl.forEach(input => {
                        if (inputEl.id == "job") {
                            inputsEl.forEach((select) => {
                                Array.from(input.options).forEach(option => {
                                    option.selected = option.value == playerData.job.name;
                                });
                            });
                        } else if (inputEl.id == "job-grade") {
                            
                        }
                    });
                    checkChange();
                })
            });

            addDataUpdater(function() {
                checkChange();
            })   
        }

        document.addEventListener("DOMContentLoaded", async function() {
            const inputEl = inputsJob[0];
            const formEl = inputEl.querySelector(".value form");
            const inputsEl = formEl.querySelectorAll(".inputs .input select");

            const optionsList = [
                { text: "--Please choose an option--", value: "" },
            ];
            for (let index = 0; index < serverData.jobs.length; index++) {
                const job = serverData.jobs[index];
                optionsList.push(
                    { text: `${job.label} (${job.name})`, value: job.name, selected: job.name == playerData.job.name}
                );
            }

            optionsList.sort((a, b) => a.text.localeCompare(b.text));

            inputsEl.forEach((select) => {
                select.innerHTML = "";

                optionsList.forEach((opt) => {
                    select.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
                });
            });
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
    <button data-action="revive" class="action">Revive</button>
    <button data-action="heal" class="action">Heal</button>
    <button data-action="armour" class="action">Full armour</button>
    <button class="action">example</button>
    <button class="action">example</button>
    <button class="action">example</button>
</div>

<?php require_once __DIR__ . "/../../includes/forms/index.php"; ?>