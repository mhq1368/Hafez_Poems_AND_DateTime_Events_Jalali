<?php
require_once __DIR__ . '/const/const.php';
require_once __DIR__ . '/const/method_const.php';
$base = \ConstStrings::baseUrl;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        <?= \ConstStrings::title ?>
    </title>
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

        <div class="nav-title">Date Endpoints</div>
        <a class="nav-link" href="#date-now">
            <span>تاریخ فعلی</span>
            <span class="method-mini">GET</span>
        </a>
        <a class="nav-link" href="#today-events">
            <span>مناسبت‌های امروز</span>
            <span class="method-mini">GET</span>
        </a>
        <a class="nav-link" href="#all-events">
            <span>تمام مناسبت‌ها</span>
            <span class="method-mini">GET</span>
        </a>
        <a class="nav-link" href="#jalali-events">
            <span>مناسبت تاریخ شمسی</span>
            <span class="method-mini">GET</span>
        </a>
    </aside>

    <main>

        <!-- بخش معرفی کل API -->
        <section class="hero" id="intro">
            <div class="badge">نسخه 1.0.0</div>
            <h1>
                <?= \ConstStrings::title ?>
            </h1>
            <p>
                <?= methods::intro() ?>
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
        

        <!-- بخش نمایش تاریخ و ساعت زنده -->
        <section class="endpoint-card section" id="date-now">
            <div class="endpoint-header">
                <span class="status">200 OK</span>
                <div class="endpoint-title">
                    <span class="path">/date/now</span>
                    <span class="method">GET</span>
                </div>
                
            </div>

              <div class="endpoint-body">
                <h2>دریافت تاریخ و ساعت فعلی</h2>
                <p>
                    این endpoint تاریخ و ساعت فعلی را بر اساس تقویم شمسی، میلادی و در صورت امکان قمری برمی‌گرداند.
                    همچنین مناسبت‌های امروز را نیز نمایش می‌دهد.
                </p>

                <div class="tabs">
                    <span class="tab">بدون پارامتر</span>
                    <span class="tab">JSON Response</span>
                    <span class="tab">Asia/Tehran</span>
                </div>

                <h3>آدرس کامل</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= $base . \ConstStrings::dateNow ?></code></pre>
                </div>

                <h3>نمونه پاسخ</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= methods::ResponseDateNow() ?></code></pre>
                </div>

            </div>
        </section>
       
        
        <!-- بخش نمایش تاریخ و مناسبت امروز -->
        <section class="endpoint-card section" id="today-events">
                    <div class="endpoint-header">
                        <span class="status">200 OK</span>
                        <div class="endpoint-title">
                            <span class="path"><?= \ConstStrings::todayEvents ?></span>
                            <span class="method">GET</span>
                        </div>
                    </div>

                    <div class="endpoint-body">
                        <h2>دریافت مناسبت‌های امروز</h2>
                        <p>
                            مناسبت‌های امروز را بر اساس تاریخ شمسی و قمری برمی‌گرداند.
                        </p>

                        <h3>آدرس کامل</h3>
                        <div class="code-block">
                            <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                            <pre><code><?= $base . \ConstStrings::todayEvents ?></code></pre>
                        </div>

                        <h3>نمونه پاسخ</h3>
                        <div class="code-block">
                            <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                            <pre><code><?= methods::ResponseTodayEvents() ?></code></pre>
                        </div>
                    </div>

        </section>

       
        <!-- بخش نمایش تمامی مناسبت ها -->
        <section class="endpoint-card section" id="all-events">
             <div class="endpoint-header">
                <span class="status">200 OK</span>
                <div class="endpoint-title">
                    <span class="path"><?= \ConstStrings::allEvents ?></span>
                    <span class="method">GET</span>
                </div>
             </div>

               <div class="endpoint-body">
                <h2>دریافت تمام مناسبت‌ها</h2>
                <p>
                    تمام مناسبت‌های ثبت‌شده شمسی و قمری را به صورت grouped و list برمی‌گرداند.
                </p>

                <h3>آدرس کامل</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= $base . \ConstStrings::allEvents ?></code></pre>
                </div>
                 <h3>نمونه پاسخ</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= methods::ResponseAllEvents() ?></code></pre>
                </div>
               </div>
        </section>


        <!-- بخش نمایش مناسبت های یک روز خاص -->
        <section class="endpoint-card section" id="jalali-events">
            <div class="endpoint-header">
                <div>
                    <span class="status">200 OK</span>
                    <span class="status error">422 Error</span>
                </div>
                <div class="endpoint-title">
                    <span class="path"><?= \ConstStrings::jalaliEvents ?></span>
                    <span class="method">GET</span>
                </div>
            </div>

            <div class="endpoint-body">
                <h2>دریافت مناسبت‌های یک تاریخ شمسی</h2>
                <p>
                    با ارسال ماه و روز شمسی، مناسبت‌های مربوط به همان تاریخ دریافت می‌شود.
                </p>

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
                        <td><code>month</code></td>
                        <td>integer</td>
                        <td>بله</td>
                        <td>ماه شمسی، عددی بین 1 تا 12</td>
                    </tr>
                    <tr>
                        <td><code>day</code></td>
                        <td>integer</td>
                        <td>بله</td>
                        <td>روز شمسی، عددی بین 1 تا 31</td>
                    </tr>
                    </tbody>
                </table>
                </div>
                

                <h3>نمونه درخواست</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= \ConstStrings::baseUrl . \ConstStrings::samplejalaliEvents ?></code></pre>
                </div>

                <h3>نمونه پاسخ موفق</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= methods::ResponseSuccessJalaliEvents() ?></code></pre>
                </div>

                 <h3>نمونه پاسخ خطا</h3>
                <div class="code-block">
                    <button class="copy-code-btn" onclick="copyBlock(this)">کپی</button>
                    <pre><code><?= methods::ResponeErrorJalaliEvents() ?></code></pre>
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
