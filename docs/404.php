
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 | صفحه پیدا نشد</title>
    <link rel="stylesheet" href="/api/docs/assets/style.css"/>
    <style>
       
    </style>
</head>
<body>

<div class="notfound-wrapper">
    <div class="notfound-card">
        <div class="notfound-badge">HTTP ERROR 404</div>
        <div class="notfound-code">404</div>
        <h1 class="notfound-title">صفحه مورد نظر پیدا نشد</h1>

        <p class="notfound-text">
            آدرسی که وارد کرده‌اید در این API یا مستندات آن وجود ندارد. ممکن است مسیر اشتباه وارد شده باشد،
            لینک مورد نظر تغییر کرده باشد، یا endpoint در حال حاضر در دسترس نباشد.
        </p>

        <div class="notfound-path">
            <?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </div>

        <div class="notfound-actions">
            <a href="/api/docs/date" class="notfound-btn primary">مستندات تاریخ و زمان و مناسبت</a>
            <a href="/api/docs/faal" class="notfound-btn primary">مستندات اشعار حافظ</a>
        </div>
    </div>
</div>

</body>
</html>
