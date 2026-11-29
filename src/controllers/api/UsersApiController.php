<?php

namespace src\controllers\api;

use src\models\User;
use src\exceptions\InvalidArgumentException;

class UsersApiController extends ApiController
{
    public function user()
    {
        if ($this->user === null) {
            $this->view->displayJson(['user' => 'No authenticated']);
            return;
        }

        $this->view->displayJson([
            'user' => $this->user->getNickname(),
            'id' => $this->user->getId()
        ]);
    }

    public function login()
    {
        $input = !empty($_POST) ? $_POST : (json_decode(file_get_contents('php://input'), true) ?? []);

        try {
            $user = User::login($input);
            $this->view->displayJson([
                'user' => $user->getNickname(),
                'id' => $user->getId()
            ]);
        } catch (InvalidArgumentException $e) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(401);
            echo json_encode([
                'user' => 'No authenticated',
                'error' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}
