<!-- Заголовок и сортировка -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Комментарии</h1>
    <div class="sort-dropdown d-flex align-items-center">
        <div class="px-3">Сортировка: </div>
        <select class="form-control" id="sortSelect">
            <option data-sort="id" data-dir="asc" <?= $sortBy === 'id' && $sortDir === 'asc' ? 'selected' : '' ?>>По ID ↑</option>
            <option data-sort="id" data-dir="desc" <?= $sortBy === 'id' && $sortDir === 'desc' ? 'selected' : '' ?>>По ID ↓</option>
            <option data-sort="created_at" data-dir="asc" <?= $sortBy === 'created_at' && $sortDir === 'asc' ? 'selected' : '' ?>>По дате ↑</option>
            <option data-sort="created_at" data-dir="desc" <?= $sortBy === 'created_at' && $sortDir === 'desc' ? 'selected' : '' ?>>По дате ↓</option>
        </select>
    </div>
</div>

<!-- Список комментариев -->
<div class="row comments-grid" id="commentsContainer" data-page="<?= $currentPage ?>" data-total-pages="<?= $totalPages ?>">
    <?php if (empty($comments)): ?>
        <div class="col-12">
            <div class="alert alert-info" id="noCommentsAlert">Комментариев пока нет. Будьте первым!</div>
        </div>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="col-md-4 mb-4">
                <div class="card comment-card h-100" data-id="<?= esc($comment['id']) ?>">
                    <div class="card-body">
                        <button type="button" class="delete-btn btn btn-sm btn-danger" data-id="<?= esc($comment['id']) ?>" title="Удалить">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="avatar mr-2">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div>
                                    <h6 class="card-title mb-1"><?= esc($comment['author_name']) ?></h6>
                                    <small class="text-muted"><?= esc($comment['email']) ?></small>
                                </div>
                            </div>
                        </div>
                        <p class="card-text"><?= nl2br(esc($comment['content'])) ?></p>
                        <span class="date text-muted">
                            <?= (new \DateTimeImmutable($comment['created_at']))->format('d.m.Y, H:i') ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Пагинация -->
<div id="paginationWrapper" class="d-flex flex-wrap justify-content-between align-items-center mb-4" <?= $totalPages <= 1 ? 'style="display:none"' : '' ?>>
    <div>Страницы: </div>
    <nav aria-label="Навигация по страницам">
        <ul class="pagination mb-0" id="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                    <a class="page-link page-num" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <span class="pagination-info">Всего: <?= $total ?></span>
</div>

<!-- Форма добавления комментария -->
<div class="comment-form-wrapper">
    <div class="success-messages bg-success p-3 my-3 text-white rounded" id="successMessage"></div>
    <div class="error-messages bg-danger p-3 my-3 text-white rounded"></div>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Добавить комментарий</h5>
        </div>
        <div class="card-body">
            <form id="commentForm" action="/api/comments" method="POST" novalidate>
                <div class="form-group position-relative">
                    <label for="authorName">Имя</label>
                    <input type="text" class="form-control" id="authorName" name="author_name" maxlength="255" required>
                    <div class="error-tooltip" id="authorNameError"></div>
                </div>

                <div class="form-group position-relative">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="255" required>
                    <div class="error-tooltip" id="emailError"></div>
                </div>

                <div class="form-group position-relative">
                    <label for="content">Комментарий</label>
                    <textarea class="form-control" id="content" name="content" rows="4" maxlength="5000" required></textarea>
                    <div class="error-tooltip" id="contentError"></div>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <span class="spinner-border spinner-border-sm d-none" id="submitSpinner" role="status" aria-hidden="true"></span>
                    Отправить
                </button>

                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrfToken">
            </form>
        </div>
    </div>
</div>
