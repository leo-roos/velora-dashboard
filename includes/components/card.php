<div class="stat<?php if(isset($class)) {echo " ".htmlspecialchars($class);} ?>" 
    <?php if(isset($id)): ?> id="<?php echo htmlspecialchars($id) ?>" <?php endif; ?>
>

        <div class="top">
            <?php if(isset($icon)): ?>
            <i class="<?php echo htmlspecialchars($icon) ?>"></i>
            <?php endif; ?>
            <?php if(isset($title)): ?>
            <div class="title">
                <?php echo htmlspecialchars($title) ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="value">
            <?php if(isset($value)) {
                echo htmlspecialchars($value ?? "");
            } ?>
            <?php if(isset($progress)): ?>
                <div class="text"><?= htmlspecialchars($progress) ?>%</div>
                <div class="bar">
                    <div class="progress" style="background-color: <?= htmlspecialchars($progress_color) ?>; width: <?= htmlspecialchars($progress) ?>%"></div>
                </div>
            <?php endif; ?>
            <?php if(isset($inputs)): ?>
            <form>
                <div class="inputs">
                    <?php foreach ($inputs as $key => $value): ?>
                        <?php $inputId = htmlspecialchars("$id-input"); ?>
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
                                    <?php if(isset($value["default"])): ?>
                                        placeholder="<?= htmlspecialchars($value["default"]) ?>"
                                    <?php endif; ?>
                                    <?php if(isset($value["value"])): ?>
                                        value="<?= htmlspecialchars($value["value"]) ?>"
                                    <?php endif; ?>
                                    type="<?= htmlspecialchars($value["type"]) ?>"
                                    name="<?= $inputId ?>"
                                    id="<?= $inputId ?>"

                                    <?php if(isset($value["min"])): ?>
                                        min="<?= htmlspecialchars($value["min"]) ?>"
                                    <?php endif; ?>
                                    <?php if(isset($value["max"])): ?>
                                        max="<?= htmlspecialchars($value["max"]) ?>"
                                    <?php endif; ?>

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
            <?php endif; ?>
        </div>
    </div>