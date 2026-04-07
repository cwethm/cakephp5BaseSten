<?php
/**
 * Admin layout
 *
 * CakePHP Admin Backend Layout
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <title><?= $this->fetch('title') ?> | Admin Panel</title>
    <?= $this->Html->meta('viewport', 'width=device-width, initial-scale=1') ?>
    <?= $this->Html->css(['admin']) ?> <!-- you can create templates/layout/css/admin.css later -->
    <?= $this->Html->script('/js/metadata.js') ?>
    <?= $this->fetch('meta') ?>
    <meta name="csrfToken" content="<?= $this->request->getAttribute('csrfToken') ?>">
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?> 
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

</head>
<body>
    <header>
        <h1>Admin Area</h1>
        <nav>
            <ul>
                <li><?= $this->Html->link('Media Browser', ['prefix' => 'Admin', 'controller' => 'MediaBrowser', 'action' => 'index']) ?></li>
                <li><?= $this->Html->link('Assets', ['prefix' => 'Admin', 'controller' => 'Assets', 'action' => 'index']) ?></li>
                <li><?= $this->Html->link('Attachments', ['prefix' => 'Admin', 'controller' => 'Attachments', 'action' => 'index']) ?></li>
            </ul>
        </nav>
    </header>

    <main>
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <footer>
        <p>Admin System - Powered by CakePHP 5</p>
    </footer>
</body>
</html>
