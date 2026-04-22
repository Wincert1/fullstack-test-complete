<?= view('layouts/header'); ?>

    <!-- Основной контент -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?= view('layouts/footer'); ?>