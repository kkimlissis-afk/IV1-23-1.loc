<?php
return [

    '~^api/articles$~' => [\src\controllers\api\ArticlesApiController::class, 'GET' => 'getAllArticles', 'POST' => 'add'],
    '~^api/article/(\d+)$~' => [\src\controllers\api\ArticlesApiController::class, 'GET' => 'view', 'POST' => 'update', 'PUT' => 'update', 'PATCH' => 'update', 'DELETE' => 'delete'],
    '~^api/user$~' => [\src\controllers\api\UsersApiController::class, 'GET' => 'user'],
    '~^api/user/login$~' => [\src\controllers\api\UsersApiController::class,'POST' => 'login']

];
