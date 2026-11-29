<?php

namespace src\models;

use src\exceptions\InvalidArgumentException;
use src\services\Db;
use src\models\User;


class  Article extends ActiveRecordEntity
{
    protected $author_id;
    protected $name;
    protected $text;
    protected $created_at;
    protected $img = null;

    protected static function getTableName(): string
    {
        return 'articles';
    }
    public function getAuthorId(): int
    {
        return $this->author_id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getText(): string
    {
        return $this->text;
    }
    public function getImg(): ?string
    {
        return $this->img;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }
    public function setName($name)
    {
        $this->name = $name;
    }

    public function setText($text)
    {
        $this->text = $text;
    }
    public function setAuthorId($authorId)
    {
        $this->author_id = $authorId;
    }

    public function getAuthor(): User
    {
        return User::getById($this->author_id);
    }




    public static function create(array $fields, array $imgFile, User $author): Article
    {
        if (empty($fields['name'])) {
            throw new \InvalidArgumentException('не передано название статьи');
        }
        if (empty($fields['text'])) {
            throw new \InvalidArgumentException('не передан текст статьи');
        }

        $article = new Article();
        $article->name = $fields['name'];
        $article->text = $fields['text'];
        $article->author_id = $author->getId();

        if (!empty($imgFile['name'])) {

            if (isset($imgFile['error']) && $imgFile['error'] !== UPLOAD_ERR_OK) {
                throw new InvalidArgumentException('Ошибка при передаче файла на server.');
            }

            if ($imgFile['size'] > 10 * 1024 * 1024) {
                throw new InvalidArgumentException('Слишком большой файл! Должно быть не более 10МБ');
            }


            $fileExtension = strtolower(pathinfo($imgFile['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($fileExtension, $allowedExtensions)) {
                throw new InvalidArgumentException('Недопустимый тип файла. Разрешены только изображения (jpg, png, gif, webp).');
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $realMimeType = finfo_file($finfo, $imgFile['tmp_name']);
            finfo_close($finfo);

            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($realMimeType, $allowedMimeTypes)) {
                throw new InvalidArgumentException('Файл подделан! Содержимое не является изображением.');
            }


            $newFileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
            
 
            $uploadsDir = __DIR__ . '/../../uploads/';
            
 
            if (!is_dir($uploadsDir)) {
                mkdir($uploadsDir, 0777, true);
            }


            $absoluteFilePath = $uploadsDir . $newFileName;
            $dbFilePath = 'uploads/' . $newFileName;

            if (!move_uploaded_file($imgFile['tmp_name'], $absoluteFilePath)) {
                throw new InvalidArgumentException('Ошибка при загрузке файла');
            }

            $article->img = $dbFilePath;
        }

        $article->save();
        return $article;
    }

    public function updateFromArray(array $fields, array $imgFile): Article
    {
        if (empty($fields['name'])) {
            throw new \InvalidArgumentException('не передано название статьи');
        }
        if (empty($fields['text'])) {
            throw new \InvalidArgumentException('не передан текст статьи');
        }

        $this->name = $fields['name'];
        $this->text = $fields['text'];

        if (!empty($imgFile['name'])) {

            if (isset($imgFile['error']) && $imgFile['error'] !== UPLOAD_ERR_OK) {
                throw new \InvalidArgumentException('Ошибка при передаче файла на сервер.');
            }


            if ($imgFile['size'] > 10 * 1024 * 1024) {
                throw new \InvalidArgumentException('Слишком большой файл! Должно быть не более 10МБ');
            }

            $fileExtension = strtolower(pathinfo($imgFile['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($fileExtension, $allowedExtensions)) {
                throw new \InvalidArgumentException('Недопустимый тип файла. Разрешены только изображения (jpg, png, gif, webp).');
            }


            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $realMimeType = finfo_file($finfo, $imgFile['tmp_name']);
            finfo_close($finfo);

            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($realMimeType, $allowedMimeTypes)) {
                throw new \InvalidArgumentException('Файл подделан! Содержимое не является изображением.');
            }

            $uploadsDir = __DIR__ . '/../../uploads/';
            if (!empty($this->img) && file_exists(__DIR__ . '/../../' . $this->img)) {
                @unlink(__DIR__ . '/../../' . $this->img);
            }

            if (!is_dir($uploadsDir)) {
                mkdir($uploadsDir, 0777, true);
            }

            $newFileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
            $absoluteFilePath = $uploadsDir . $newFileName;
            $dbFilePath = 'uploads/' . $newFileName;

            if (!move_uploaded_file($imgFile['tmp_name'], $absoluteFilePath)) {
                throw new \InvalidArgumentException('Ошибка при загрузке файла');
            }

            $this->img = $dbFilePath;
        }

        $this->save();
        return $this;
    }

    public static function searchByName(string $searchString): ?array
    {
        return parent::search('name', $searchString);
    }
}
