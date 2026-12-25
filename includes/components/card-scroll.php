<div class="stat scroll<?php if(isset($class)) {echo " ".htmlspecialchars($class);} ?>" 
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
    <?php if (isset($value)): ?>
        <div class="value">
            <?php echo htmlspecialchars($value ?? "") ?>
        </div>
    <?php endif; ?>
    <div class="content">
        <?php if (isset($items)): ?>
            <?php foreach ($items as $key => $value): ?>
                <div class="item"><?= $value ?></div>
            <?php endforeach; ?>
        <?php elseif (isset($elements)): ?>
            <?php foreach ($elements as $key => $value) {
                echo $value;
            }
            ?>
        <?php else: ?>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
            <div class="item">aaaa</div>
        <?php endif; ?>
    </div>
</div>