<?php $menuConfig = loadMenuConfig(); ?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <?php foreach ($menuConfig['modules'] as $module => $config): ?>
                <?php if (userCanAccess($config['allowed_roles'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../<?= $module ?>/index.php"><?= $config['label'] ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
            <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
        </ul>
    </div>
</nav>