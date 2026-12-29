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
            <?php if(isset($content)) {
                echo $content ?? "";
            } ?>
            <?php if(isset($progress)): ?>
                <div class="text"><?= htmlspecialchars($progress) ?>%</div>
                <div class="bar">
                    <div class="progress" style="background-color: <?= htmlspecialchars($progress_color) ?>; width: <?= htmlspecialchars($progress) ?>%"></div>
                </div>
            <?php endif; ?>
            <?php if(isset($inputs)): ?>
                <?php include "input-helper.php" ?>
            <?php endif; ?>
        </div>
    </div>