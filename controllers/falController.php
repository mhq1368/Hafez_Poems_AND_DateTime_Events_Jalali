<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/response.php';

class falController
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function random()
    {
        $stmt = $this->pdo->query('SELECT * FROM tblfals ORDER BY RAND() LIMIT 1');
    $fal = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fal) {
        jsonResponse([
            'status' => true,
            'message' => 'فال تصادفی با موفقیت دریافت شد',
            'data' => $fal
        ]);
    }

    jsonResponse([
        'status' => false,
        'message' => 'هیچ فالی در دیتابیس وجود ندارد'
    ], 404);
    }

    public function show($id)
    {
        $stmt = $this->pdo->prepare('
            SELECT id, title, poem, interpretation 
            FROM tblfals 
            WHERE id = :id 
            LIMIT 1
        ');

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $fal = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fal) {
            jsonResponse([
                'status' => false,
                'message' => 'فالی با این شناسه پیدا نشد'
            ], 404);
        }

        jsonResponse([
            'status' => true,
            'message' => 'فال با موفقیت دریافت شد',
            'data' => $fal
        ]);
        
    }

    public function all()
    {
        $stmt = $this->pdo->query('
            SELECT id, title, poem, interpretation 
            FROM tblfals 
            ORDER BY id DESC
        ');

        $fals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse([
            'status' => true,
            'message' => 'لیست فال‌ها دریافت شد',
            'count' => count($fals),
            'data' => $fals
        ]);
        
    }
}

?>