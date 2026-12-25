<div class="stat scroll<?php if(isset($class)) {echo " ".htmlspecialchars($class);} ?>" 
    <?php if(isset($id)): ?> id="<?php echo htmlspecialchars($id) ?>" <?php endif; ?>
>
    <div class="top">
        <?php if($icon): ?>
            <i class="<?php echo htmlspecialchars($icon) ?>"></i>
        <?php endif; ?>
        <div class="title">
            <?php echo htmlspecialchars($title) ?>
        </div>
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