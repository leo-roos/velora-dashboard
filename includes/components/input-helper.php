<?php if(isset($inputs)): ?>
    <form>
        <?php $inputTypes = "";?> 
        <div class="inputs">
            <?php foreach ($inputs as $key => $value): ?>
                <?php
                $inputTypes .= $value["type"];
                $inputId = htmlspecialchars("$id-$key"); 
                ?>
                <div class="input">
                    <?php if($value["type"] == "select"): ?>
                        <select
                            name="<?= $inputId ?>"
                            id="<?= $inputId ?>"
                        >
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
        <?php if(!isset($disableSave) || !$disableSave): ?>
        <div class="save">
            <button class="button disabled" type="submit">Save Changes</button>
        </div>
        <?php endif; ?>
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
            formData.inputEls = inputsEls;
            formData.updateInput = (inputIndex, newValue) => {
                const inputEl = formEl.querySelector(`.inputs .input #<?=$id?>-${inputIndex}`);
                let changed = false;
                if (inputEl.type == "number") {
                    if (inputEl.placeholder != newValue) {
                        inputEl.placeholder = newValue;
                        changed = true;
                    }
                } else if (inputEl.localName == "select") {
                    const optionsList = [
                        { text: "--Please choose an option--", value: "" },
                    ];
                    inputEl.innerHTML = "";
                    newValue.forEach((opt) => {
                        inputEl.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
                    });

                    changed = true;
                }

                if (changed) formData.hasInputsChanged();
            }
            formData.hasInputsChanged = () => {
                let changed = false;

                inputsEls.forEach(input => {
                    let inputChanged = IsValueValid(input);
                    if (input.localName == "input") {
                        inputChanged = inputChanged && input.value != input.placeholder
                    }
                    if(inputChanged) {
                        changed = true;
                    }
                    input.classList.toggle("changes", inputChanged)
                });
                
                saveEl.classList.toggle("changes", changed)

                return changed;
            }
            function IsValueValid(input) {
                if (input.type == "number") {
                    if (input.value == "") {
                        return false;
                    }
                } else if (input.localName == "select") {
                    if (input.value == "") {
                        return false;
                    }
                }
                
                if (formData?.isValid) {
                    return formData.isValid(input);
                }
                return true;
            }

            <?php if($inputTypes != "button"): ?>
            formEl.addEventListener("submit", function(event) {
                event.preventDefault();
                if (formData.hasInputsChanged()) {
                    const data = Object.fromEntries(new FormData(formEl));
                    formData.submit(data, formEl);
                }
            })

            inputsEls.forEach(input => {
                input.addEventListener(input.localName == "input" ? "input" : "change", function() {
                    formData.hasInputsChanged();
                    if (input.localName == "select") {
                        if (formData.valueUpdated) {
                            formData.valueUpdated(input);
                        }
                    }
                })
            });
            <?php else: ?>
            inputsEls.forEach(input => {
                input.addEventListener("click", function() {
                   event.preventDefault();
                    formData.submit({}, formEl);
                })
            });
            <?php endif; ?>
        }
    </script>
<?php endif; ?>