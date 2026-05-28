<?php
require_once __DIR__ . '/const/const.php';
require_once __DIR__ . '/const/method_const.php';
require_once __DIR__ . '/const/method_faal_const.php';
$base = \ConstStrings::baseUrl;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fal & Date API Docs</title>
    <link rel="stylesheet" href="/api/docs/assets/style.css">
   
</head>
<body>

<div class="layout">

    <aside>
        <div class="brand">
            <div class="brand-logo">API</div>
            <div>
                <div class="brand-title">Fal & Date API</div>
                <div class="brand-subtitle">مستندات دستی API</div>
            </div>
        </div>

        <div class="nav-title">شروع</div>
        <a class="nav-link" href="#intro">معرفی</a>
        <a class="nav-link" href="#base">Base URL</a>

        <div class="nav-title">Faals Endpoints</div>
        <a class="nav-link" href="#faal">
            <span>
                <?= \ConstStrings::faal ?>
            </span>
            <span class="method-mini">GET</span>
        </a>
        <a class="nav-link" href="#faals">
            <span><?= \ConstStrings::faals ?></span>
            <span class="method-mini">GET</span>
        </a>
        <a class="nav-link" href="#faalid">
            <span>
                <?= \ConstStrings::faalid ?>
            </span>
            <span class="method-mini">GET</span>
        </a>
       
    </aside>

    <main>

        <!-- بخش معرفی کل API -->
        <section class="hero" id="intro">
            <div class="badge">نسخه 1.0.0</div>
            <h1>
                <?= \ConstStrings::faaltitle ?>
            </h1>
            <p>
                <?= \FaalMethods::intro() ?>
            </p>

            <div class="code-block">
                <button class="copy-code-btn" onclick="copyText('baseUrl', this)">کپی</button>
                <pre><code id="baseUrl"><?= \ConstStrings::baseUrl ?></code></pre>
            </div>
            <h3>نمونه پاسخ</h3>
            <div class="code-block">
                <button class="copy-code-btn" onclick="copyText('baseUrl', this)">کپی</button>
                <pre><code><?= methods::ResponseBaseUrl() ?></code></pre>
            </div>
        </section>

        
        <!-- بخش کل API به صورت خلاصه -->
        <section class="section" id="base">
            <h2>اطلاعات کلی</h2>

            <div class="info-grid">
                <div class="info-card">
                    <div class="label">Base URL</div>
                    <div class="value" style="direction:ltr;font-size:16px;"><?= \ConstStrings::baseUrl ?></div>
                </div>

                <div class="info-card">
                    <div class="label">فرمت پاسخ</div>
                    <div class="value">JSON</div>
                </div>

                <div class="info-card">
                    <div class="label">Encoding</div>
                    <div class="value">UTF-8</div>
                </div>
            </div>
        </section>
        

        <!-- بخش نمایش فال تصادفی -->
        <section class="endpoint-card section" id="faal">
            <div class="endpoint-header">
                <span class="status">200 OK</span>
                <div class="endpoint-title">
                    <span class="path"><?= \ConstStrings::faalurl ?></span>
                    <span class="method">GET</span>
                </div>
                
            </div>

              <div class="endpoint-body">
                <h2>
                    <?= \ConstStrings::faalpoemsrandom ?>
                </h2>
                <p>
                   <?= \FaalMethods::faalpoemsrandom_text() ?>
                </p>

                <div class="tabs">
                    <span class="tab">بدون پارامتر</span>
                    <span class="tab">JSON Response</span>
                </div>

                <h3>آدرس کامل</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= $base . \ConstStrings::faalurl ?></code></pre>
                </div>

                <h3>نمونه پاسخ</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= \FaalMethods::Responsefaal() ?></code></pre>
                </div>

            </div>
        </section>
       
        
        <!-- بخش نمایش تمامی فال ها -->
        <section class="endpoint-card section" id="faals">
                    <div class="endpoint-header">
                        <span class="status">200 OK</span>
                        <div class="endpoint-title">
                            <span class="path"><?= \ConstStrings::faalsurl ?></span>
                            <span class="method">GET</span>
                        </div>
                    </div>

                    <div class="endpoint-body">
                        <h2>
                            <?= \ConstStrings::faalpoems ?>
                        </h2>
                        <p>
                            <?= \FaalMethods::faalpoems_text() ?>
                        </p>
                    <div class="tabs">
                        <span class="tab">بدون پارامتر</span>
                        <span class="tab">JSON Response</span>
                    </div>
                        <h3>آدرس کامل</h3>
                        <div class="code-block">
                            <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                            <pre><code><?= $base . \ConstStrings::faalsurl ?></code></pre>
                        </div>

                        <h3>نمونه پاسخ</h3>
                        <div class="code-block">
                            <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                            <pre><code><?= \FaalMethods::Responsefaals() ?></code></pre>
                        </div>
                    </div>

        </section>

       
        <!-- بخش نمایش فال (شعر) براساس آی دی -->
        <section class="endpoint-card section" id="faalid">
             <div class="endpoint-header">
                <span class="status">200 OK</span>
                <div class="endpoint-title">
                    <span class="path"><?= \ConstStrings::faalidurl ?></span>
                    <span class="method">GET</span>
                </div>
             </div>

               <div class="endpoint-body">
                <h2>
                    <?= \ConstStrings::faalpoemsid ?>
                </h2>
                <p>
                    <?= \FaalMethods::fallpoemsid_text() ?>
                </p>
                <div class="tabs">
                    <span class="tab">با پارامتر id </span>
                    <span class="tab">JSON Response</span>
                </div>
                <h3>پارامترها</h3>
                <div class="params-table-wrapper">
                    <table class="params-table">
                    <thead>
                    <tr >
                        <th>نام</th>
                        <th>نوع</th>
                        <th>اجباری</th>
                        <th>توضیح</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><code>ID</code></td>
                        <td>integer</td>
                        <td>بله</td>
                        <td>شناسه شعر به صورت عددی بین 1 تا 495 می باشد</td>
                    </tr>
                    </tbody>
                </table>
                </div>
                <h3>آدرس کامل</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= $base . \ConstStrings::faalidurl ?></code></pre>
                </div>
                <h3>نمونه پاسخ</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= \FaalMethods::ResponseFaalID() ?></code></pre>
                </div>
               </div>
        </section>


     
          <div class="footer">
            ساخته‌شده برای مستندسازی دستی API — قابل ویرایش داخل همین فایل HTML
        </div>

    </main>
</div>
<script src="/api/docs/assets/script/copy.js"></script>
</body>
</html>
