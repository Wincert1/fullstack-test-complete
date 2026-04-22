<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Сидер для таблицы комментариев.
 */
class CommentSeeder extends Seeder
{
    /**
     * Вставить тестовые комментарии.
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'author_name' => 'Иван Петров',
                'email'       => 'ivan@example.com',
                'content'     => 'Отличный сайт! Очень полезная информация.',
                'created_at'  => '2025-01-10 10:30:00',
            ],
            [
                'author_name' => 'Мария Сидорова',
                'email'       => 'maria@example.com',
                'content'     => 'Спасибо за статью. Жду новых публикаций!',
                'created_at'  => '2025-01-11 14:45:00',
            ],
            [
                'author_name' => 'Алексей Козлов',
                'email'       => 'alexey@example.com',
                'content'     => 'Интересный материал. Есть пара вопросов по теме.',
                'created_at'  => '2025-01-12 09:15:00',
            ],
            [
                'author_name' => 'Елена Новикова',
                'email'       => 'elena@example.com',
                'content'     => 'Очень подробно и понятно написано. Рекомендую!',
                'created_at'  => '2025-01-13 16:20:00',
            ],
            [
                'author_name' => 'Дмитрий Волков',
                'email'       => 'dmitry@example.com',
                'content'     => 'Добавил сайт в закладки. Буду следить за обновлениями.',
                'created_at'  => '2025-01-14 11:00:00',
            ],
        ];

        $this->db->table('comments')->insertBatch($data);
    }
}
