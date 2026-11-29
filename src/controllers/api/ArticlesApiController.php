<?php

namespace src\controllers\api;

use src\models\Article;
use src\exceptions\NotFoundException;
use src\exceptions\UnauthorizedException;
use src\exceptions\ForbiddenException;

class ArticlesApiController extends ApiController
{
    public function getAllArticles()
    {
        $articles = Article::findAll();
        $this->view->displayJson(['articles' => $articles]);
    }

    public function view($id)
    {
        $article = Article::getById($id);
        if ($article === null) {
            throw new NotFoundException('Статья не найдена.');
        }
        $this->view->displayJson(['article' => $article]);
    }

    public function add()
    {
        if ($this->user === null) {
            throw new UnauthorizedException('Для создания статьи необходимо войти в свой аккаунт!');
        }

        $input = !empty($_POST) ? $_POST : (json_decode(file_get_contents('php://input'), true) ?? []);

        if (empty($input['name']) || empty($input['text'])) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['error' => 'Заголовок и текст статьи обязательны.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $articleData = [
            'name' => $input['name'],
            'text' => $input['text']
        ];

        try {
            $article = Article::create($articleData, $_FILES['file'] ?? [], $this->user);

            $this->view->displayJson([
                'result' => 'ok',
                'article' => $article
            ]);
            exit;
        } catch (\Throwable $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode([
                'error' => 'Database exception',
                'message' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function update($id)
    {
        if ($this->user === null) {
            throw new UnauthorizedException('Необходимо авторизоваться.');
        }

        $article = Article::getById($id);
        if ($article === null) {
            header('Content-Type: application/json');
            http_response_code(404);
            echo json_encode(['error' => 'Статья не найдена.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($article->getAuthorId() !== $this->user->getId()) {
            throw new ForbiddenException('У вас нет прав на редактирование этой статьи.');
        }

    
        $input = !empty($_POST) ? $_POST : (json_decode(file_get_contents('php://input'), true) ?? []);

        if (empty($input['name']) || empty($input['text'])) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['error' => 'Заголовок и текст обязательны.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        try {
            $article->updateFromArray($input, $_FILES['file'] ?? []);

            $this->view->displayJson([
                'result' => 'ok',
                'article' => $article
            ]);
            exit;
        } catch (\Throwable $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['error' => 'Ошибка базы данных', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function delete($id)
    {
        if ($this->user === null) {
            throw new UnauthorizedException('Для удаления статьи необходимо авторизоваться.');
        }

        $article = Article::getById($id);
        if ($article === null) {
            header('Content-Type: application/json');
            http_response_code(404);
            echo json_encode(['error' => 'Статья не найдена.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($article->getAuthorId() !== $this->user->getId()) {
            throw new ForbiddenException('У вас нет прав для удаления этой статьи.');
        }

        $article->delete();

        $this->view->displayJson([
            'result' => 'ok',
            'message' => 'Статья успешно удалена'
        ]);
        exit;
    }
}