<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Модель для работы с комментариями.
 */
class CommentModel extends Model
{
    /**
     * Имя таблицы.
     *
     * @var string
     */
    protected $table = 'comments';

    /**
     * Первичный ключ.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Использовать автоинкремент.
     *
     * @var bool
     */
    protected $useAutoIncrement = true;

    /**
     * Тип возвращаемого значения.
     *
     * @var string
     */
    protected $returnType = 'array';

    /**
     * Использовать мягкое удаление.
     *
     * @var bool
     */
    protected $useSoftDeletes = false;

    /**
     * Разрешённые поля для вставки/обновления.
     *
     * @var list<string>
     */
    protected $allowedFields = [
        'author_name',
        'email',
        'content',
        'created_at',
    ];

    /**
     * Использовать временные метки.
     *
     * @var bool
     */
    protected $useTimestamps = false;

    /**
     * Правила валидации.
     *
     * @var array<string, string>
     */
    protected $validationRules = [
        'author_name' => 'required|max_length[255]',
        'email'       => 'required|valid_email|max_length[255]',
        'content'     => 'required|max_length[5000]',
    ];

    /**
     * Сообщения валидации.
     *
     * @var array<string, array<string, string>>
     */
    protected $validationMessages = [
        'author_name' => [
            'required'   => 'Имя автора обязательно для заполнения',
            'max_length' => 'Имя автора не может превышать 255 символов',
        ],
        'email' => [
            'required'    => 'Email обязателен для заполнения',
            'valid_email' => 'Введите корректный email адрес',
            'max_length'  => 'Email не может превышать 255 символов',
        ],
        'content' => [
            'required'   => 'Текст комментария обязателен',
            'max_length' => 'Текст комментария не может превышать 5000 символов',
        ],
    ];

    /**
     * Пропустить валидацию.
     *
     * @var bool
     */
    protected $skipValidation = false;

    /**
     * Очищать правила валидации.
     *
     * @var bool
     */
    protected $cleanValidationRules = true;

    /**
     * Получить комментарии с пагинацией и сортировкой.
     *
     * @param int         $page    Номер страницы (начиная с 1)
     * @param int         $perPage Количество элементов на странице
     * @param string      $sortBy  Поле для сортировки
     * @param string      $sortDir Направление сортировки (asc/desc)
     * @param int|null    $total   Общее количество (выходной параметр)
     *
     * @return array<array<string, mixed>>
     */
    public function getCommentsPaginated(
        int $page = 1,
        int $perPage = 3,
        string $sortBy = 'created_at',
        string $sortDir = 'desc',
        ?int &$total = null
    ): array {
        $allowedSortFields = ['id', 'created_at'];
        $sortBy = in_array($sortBy, $allowedSortFields, true) ? $sortBy : 'created_at';
        $sortDir = strtolower($sortDir) === 'asc' ? 'ASC' : 'DESC';

        $total = $this->countAllResults();

        $offset = ($page - 1) * $perPage;

        return $this->orderBy($sortBy, $sortDir)
                    ->findAll($perPage, $offset);
    }

    /**
     * Получить общее количество страниц.
     *
     * @param int $perPage Количество элементов на странице
     *
     * @return int
     */
    public function getTotalPages(int $perPage = 3): int
    {
        $total = $this->countAllResults();
        return (int) ceil($total / $perPage);
    }

    /**
     * Создать новый комментарий.
     *
     * @param array<string, mixed> $data Данные комментария
     *
     * @return int|string ID вставленной записи
     *
     * @throws \RuntimeException
     */
    public function createComment(array $data)
    {
        $data['created_at'] = date('Y-m-d, H:i:s');

        return $this->insert($data);
    }

    /**
     * Удалить комментарий по ID.
     *
     * @param int $id ID комментария
     *
     * @return bool
     */
    public function deleteComment(int $id): bool
    {
        return $this->delete($id);
    }
}
