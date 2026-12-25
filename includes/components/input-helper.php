<div class="stat<?= isset($class) ? ' ' . htmlspecialchars($class) : '' ?>"
    <?= isset($id) ? 'id="' . htmlspecialchars($id) . '"' : '' ?>>

    <div class="top">
        <?php if (isset($icon)): ?>
            <i class="<?= htmlspecialchars($icon) ?>"></i>
        <?php endif; ?>

        <?php if (isset($title)): ?>
            <div class="title"><?= htmlspecialchars($title) ?></div>
        <?php endif; ?>
    </div>

    <div class="value">
        <?= isset($value) ? htmlspecialchars($value) : '' ?>

        <?php if (isset($progress)): ?>
            <div class="text"><?= htmlspecialchars($progress) ?>%</div>

            <div class="bar">
                <div class="progress"
                    style="background-color: <?= htmlspecialchars($progress_color) ?>; width: <?= htmlspecialchars($progress) ?>%">
                </div>
            </div>
        <?php endif; ?>

        <?php if(isset($inputs)): ?>
            <form>
                <div class="inputs">
                    <?php foreach ($inputs as $key => $value): ?>
                        <?php $inputId = htmlspecialchars("$id-$key"); ?>
                        <div class="input">
                            <?php if($value["type"] == "select"): ?>
                                <select>
                                    <option value="">--Please choose an option--</option>
                                    <?php foreach ($value["options"] as $key2 => $value2): ?>
                                        <option value="<?= htmlspecialchars($key2) ?>" <?= $value2["default"] == 1 ? "selected" : "" ?>><?= htmlspecialchars($value2["label"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input
                                    <?= isset($value["type"]) ? 'type="' . htmlspecialchars($value["type"]) . '"' : '' ?>
                                    <?= isset($value["placeholder"]) ? 'placeholder="' . htmlspecialchars($value["placeholder"]) . '"' : '' ?>
                                    <?= isset($value["value"]) ? 'value="' . htmlspecialchars($value["value"]) . '"' : '' ?>
                                    <?= isset($value["min"]) ? 'min="' . htmlspecialchars($value["min"]) . '"' : '' ?>
                                    <?= isset($value["max"]) ? 'max="' . htmlspecialchars($value["max"]) . '"' : '' ?>
                                    name="<?= $inputId ?>"
                                    id="<?= $inputId ?>"

                                    <?php if (isset($value["data-account"])): ?>
                                        data-account="<?= htmlspecialchars($value["data-account"]) ?>"
                                    <?php endif; ?>
                                >
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="save">
                    <button class="button disabled" type="submit">Save Changes</button>
                </div>
            </form>

            <script>
                const <?= lcfirst($id) ?>Form = {
                    submit: (data, formEl) => submit<?= ucfirst($id) ?>Form(data, formEl),
                }

                {
                    const formEl = document.querySelector(".stat#<?= $id ?> form");
                    const inputsEls = formEl.querySelectorAll(".inputs .input input, .inputs .input select");
                    const saveEl = formEl.querySelector(".save button");

                    const formData = <?= lcfirst($id) ?>Form;
                    formData.updateInput = (inputIndex, newValue) => {
                        const inputEl = formEl.querySelector(`.inputs .input #<?=$id?>-${inputIndex}`);
                        let changed = false;
                        if (inputEl.type == "number") {
                            if (inputEl.placeholder != newValue) {
                                inputEl.placeholder = newValue;
                                changed = true;
                            }
                        }

                        if (changed) HasInputsChanged();
                    }
                    function IsValueValid(input) {
                        if (input.type == "number") {
                            if (input.value == "") {
                                return false;
                            }
                        }
                        
                        if (formData?.isValid) {
                            return formData.isValid();
                        }
                        return true;
                    }

                    function HasInputsChanged() {
                        let changed = false;

                        inputsEls.forEach(input => {
                            const inputChanged = IsValueValid(input) && input.value != input.placeholder;
                            if(inputChanged) {
                                changed = true;
                            }
                            input.classList.toggle("changes", inputChanged)
                        });
                        
                        saveEl.classList.toggle("changes", changed)

                        return changed;
                    }

                    inputsEls.forEach(input => {
                        input.addEventListener(input.localName == "input" ? "input" : "change", function() {
                            HasInputsChanged();
                        })
                    });

                    formEl.addEventListener("submit", function(event) {
                        event.preventDefault();
                        if (HasInputsChanged()) {
                            const data = Object.fromEntries(new FormData(formEl));
                            formData.submit(data, formEl);
                        }
                    })
                }
            </script>
        <?php endif; ?>
    </div>
</div>