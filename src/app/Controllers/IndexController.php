<?php

namespace App\Controllers;

use App\Models\CommentModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Контроллер для работы с комментариями.
 */
class IndexController extends BaseController
{
    /**
     * Количество комментариев на странице.
     *
     * @var int
     */
    private const PER_PAGE = 3;

    /**
     * Отображение главной страницы с комментариями.
     *
     * @return string
     */
    public function index(): string
    {
        $model = new CommentModel();

        $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
        $sortDir = $this->request->getGet('sort_dir') ?? 'desc';
        $page = (int) ($this->request->getGet('page') ?? 1);

        $total = 0;
        $comments = $model->getCommentsPaginated($page, self::PER_PAGE, $sortBy, $sortDir, $total);
        $totalPages = (int) ceil($total / self::PER_PAGE);

        $content = view('index', [
            'comments'    => $comments,
            'total'       => $total,
            'totalPages'  => $totalPages,
            'currentPage' => $page,
            'sortBy'      => $sortBy,
            'sortDir'     => $sortDir,
            'perPage'     => self::PER_PAGE,
        ]);

        return view('layouts/default', [
            'title'       => 'Главная',
            'currentPage' => 'home',
            'content'     => $content,
        ]);
    }

    /**
     * Получить список комментариев (AJAX).
     *
     * @return ResponseInterface
     */
    public function list(): ResponseInterface
    {
        $model = new CommentModel();

        $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
        $sortDir = $this->request->getGet('sort_dir') ?? 'desc';
        $page = (int) ($this->request->getGet('page') ?? 1);

        $total = 0;
        $comments = $model->getCommentsPaginated($page, self::PER_PAGE, $sortBy, $sortDir, $total);
        $totalPages = (int) ceil($total / self::PER_PAGE);

        return $this->response->setJSON([
            'success'     => true,
            'comments'    => $comments,
            'total'       => $total,
            'totalPages'  => $totalPages,
            'currentPage' => $page,
        ]);
    }

    /**
     * Создать новый комментарий (AJAX).
     *
     * @return ResponseInterface
     */
    public function create(): ResponseInterface
    {
        $model = new CommentModel();

        $data = [
            'author_name' => $this->request->getPost('author_name'),
            'email'       => $this->request->getPost('email'),
            'content'     => $this->request->getPost('content'),
        ];

        if (!$model->validate($data)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $model->errors(),
            ])->setStatusCode(422);
        }

        try {
            $id = $model->createComment($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Комментарий успешно добавлен',
                'id'      => $id,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Не удалось создать комментарий: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['general' => 'Не удалось сохранить комментарий'],
            ])->setStatusCode(500);
        }
    }

    /**
     * Удалить комментарий (AJAX).
     *
     * @param int|null $id ID комментария
     *
     * @return ResponseInterface
     */
    public function delete(?int $id = null): ResponseInterface
    {
        if ($id === null) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['ID комментария не указан'],
            ])->setStatusCode(400);
        }

        $model = new CommentModel();

        $comment = $model->find($id);
        if ($comment === null) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['Комментарий не найден'],
            ])->setStatusCode(404);
        }

        try {
            $model->deleteComment($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Комментарий успешно удален',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Не удалось удалить комментарий: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['general' => 'Не удалось удалить комментарий'],
            ])->setStatusCode(500);
        }
    }
}
