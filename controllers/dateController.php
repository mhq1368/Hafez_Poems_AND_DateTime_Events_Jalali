<?php
require_once __DIR__ . '/../helpers/response.php';

use Morilog\Jalali\Jalalian;




class dateController
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
     * |--------------------------------------------------------------------------
     * | مسیر فایل مناسبت‌های شمسی
     * |--------------------------------------------------------------------------
     */
    private function jalaliOccasionsFilePath(): string
    {
        return __DIR__ . '/../date/occasions.php';
    }

    /*
     * |--------------------------------------------------------------------------
     * | مسیر فایل مناسبت‌های قمری
     * |--------------------------------------------------------------------------
     */
    private function hijriOccasionsFilePath(): string
    {
        return __DIR__ . '/../date/occasions_hijri.php';
    }

    /*
     * |--------------------------------------------------------------------------
     * | خواندن مناسبت‌ها از فایل
     * |--------------------------------------------------------------------------
     */
    private function loadOccasionsFromFile(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $occasions = require $filePath;

        return is_array($occasions) ? $occasions : [];
    }

    /*
     * |--------------------------------------------------------------------------
     * | خواندن مناسبت‌های شمسی
     * |--------------------------------------------------------------------------
     */
    private function loadJalaliOccasions(): array
    {
        return $this->loadOccasionsFromFile($this->jalaliOccasionsFilePath());
    }

    /*
     * |--------------------------------------------------------------------------
     *  | خواندن مناسبت‌های قمری
     * |--------------------------------------------------------------------------
     */
    private function loadHijriOccasions(): array
    {
        return $this->loadOccasionsFromFile($this->hijriOccasionsFilePath());
    }

    /**
     * |--------------------------------------------------------------------------
     * | ساخت کلید تاریخ به صورت MM/DD
     * |--------------------------------------------------------------------------
     */
    private function makeMonthDayKey(int $month, int $day): string
    {
        return sprintf('%02d/%02d', $month, $day);
    }

    /*
     * |--------------------------------------------------------------------------
     * | دریافت مناسبت‌های یک روز از آرایه مناسبت‌ها
     * |--------------------------------------------------------------------------
     */
    private function getOccasionsByDateKey(array $occasions, int $month, int $day): array
    {
        $key = $this->makeMonthDayKey($month, $day);
        $items = $occasions[$key] ?? [];

        return is_array($items) ? $items : [];
    }

    /*
     * |--------------------------------------------------------------------------
     * | دریافت مناسبت‌های شمسی یک روز
     * |--------------------------------------------------------------------------
     */
    private function getJalaliOccasionsByDate(int $month, int $day): array
    {
        return $this->getOccasionsByDateKey($this->loadJalaliOccasions(), $month, $day);
    }

    /*
     * |--------------------------------------------------------------------------
     * | دریافت مناسبت‌های قمری یک روز
     * |--------------------------------------------------------------------------
     */
    private function getHijriOccasionsByDate(int $month, int $day): array
    {
        return $this->getOccasionsByDateKey($this->loadHijriOccasions(), $month, $day);
    }

    /*
     * |--------------------------------------------------------------------------
     * | نرمال‌سازی یک مناسبت
     * |--------------------------------------------------------------------------
     */
    private function normalizeOccasion(array $occasion, string $defaultCalendar): array
    {
        return [
            'title' => $occasion['title'] ?? '',
            'description' => $occasion['description'] ?? '',
            'type' => $occasion['type'] ?? 'event',
            'calendar' => $occasion['calendar'] ?? $defaultCalendar,
            'holiday' => isset($occasion['holiday']) ? (bool) $occasion['holiday'] : false,
        ];
    }

    /*
     * |--------------------------------------------------------------------------
     * | نرمال‌سازی لیست مناسبت‌ها
     * |--------------------------------------------------------------------------
     */
    private function normalizeOccasions(array $occasions, string $defaultCalendar): array
    {
        $result = [];

        foreach ($occasions as $occasion) {
            if (is_array($occasion)) {
                $result[] = $this->normalizeOccasion($occasion, $defaultCalendar);
            }
        }

        return $result;
    }

    /*
     * |--------------------------------------------------------------------------
     * | ادغام مناسبت‌های شمسی و قمری
     * |--------------------------------------------------------------------------
     */
    private function getCombinedOccasions(
        int $jalaliMonth,
        int $jalaliDay,
        int $hijriMonth,
        int $hijriDay
    ): array {
        $jalaliOccasions = $this->normalizeOccasions(
            $this->getJalaliOccasionsByDate($jalaliMonth, $jalaliDay),
            'jalali'
        );

        $hijriOccasions = $this->normalizeOccasions(
            $this->getHijriOccasionsByDate($hijriMonth, $hijriDay),
            'hijri'
        );

        return array_merge($jalaliOccasions, $hijriOccasions);
    }

    /*
     * |--------------------------------------------------------------------------
     * | تشخیص تعطیل بودن روز بر اساس مناسبت‌ها
     * |--------------------------------------------------------------------------
     */
    private function hasHoliday(array $occasions): bool
    {
        foreach ($occasions as $occasion) {
            if (!empty($occasion['holiday'])) {
                return true;
            }
        }

        return false;
    }

    /*
     * |--------------------------------------------------------------------------
     * | اعتبارسنجی ماه و روز شمسی
     * |--------------------------------------------------------------------------
     */
    private function validateJalaliMonthDay(int $month, int $day): bool
    {
        if ($month < 1 || $month > 12) {
            return false;
        }

        if ($day < 1 || $day > 31) {
            return false;
        }

        if ($month >= 7 && $month <= 11 && $day > 30) {
            return false;
        }

        if ($month === 12 && $day > 30) {
            return false;
        }

        return true;
    }

    /*
     * |--------------------------------------------------------------------------
     * | اعتبارسنجی ماه و روز قمری
     * |--------------------------------------------------------------------------
     */
    private function validateHijriMonthDay(int $month, int $day): bool
    {
        if ($month < 1 || $month > 12) {
            return false;
        }

        if ($day < 1 || $day > 30) {
            return false;
        }

        return true;
    }

    /*
     * |--------------------------------------------------------------------------
     * | تبدیل تاریخ میلادی به قمری
     * |--------------------------------------------------------------------------
     * | نیازمند فعال بودن ext-intl در PHP
     */
    private function gregorianToHijri(int $year, int $month, int $day): ?array
    {
        if (!class_exists('IntlDateFormatter')) {
            return null;
        }

        try {
            $date = new DateTime(sprintf('%04d-%02d-%02d', $year, $month, $day), new DateTimeZone('UTC'));

            $formatter = new IntlDateFormatter(
                'en_US@calendar=islamic-civil',
                IntlDateFormatter::FULL,
                IntlDateFormatter::FULL,
                'UTC',
                IntlDateFormatter::TRADITIONAL,
                'yyyy/MM/dd'
            );

            $formatted = $formatter->format($date);

            if (!$formatted) {
                return null;
            }

            $parts = explode('/', $formatted);

            if (count($parts) !== 3) {
                return null;
            }

            return [
                'year' => (int) $parts[0],
                'month' => (int) $parts[1],
                'day' => (int) $parts[2],
                'formatted' => sprintf('%04d/%02d/%02d', (int) $parts[0], (int) $parts[1], (int) $parts[2]),
            ];
        } catch (Throwable $e) {
            return null;
        }
    }

    /*
     * |--------------------------------------------------------------------------
     * | تبدیل همه مناسبت‌ها از حالت گروه‌بندی‌شده به لیست ساده
     * |--------------------------------------------------------------------------
     */
    private function flattenOccasions(array $groupedOccasions, string $defaultCalendar): array
    {
        $result = [];

        foreach ($groupedOccasions as $dateKey => $items) {
            $dateParts = explode('/', $dateKey);

            if (count($dateParts) !== 2) {
                continue;
            }

            [$month, $day] = $dateParts;

            if (!is_array($items)) {
                continue;
            }

            foreach ($items as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $normalized = $this->normalizeOccasion($item, $defaultCalendar);

                $result[] = [
                    'id' => $defaultCalendar . '-' . $dateKey . '-' . ($index + 1),
                    'month' => (int) $month,
                    'day' => (int) $day,
                    'date_key' => $dateKey,
                    'title' => $normalized['title'],
                    'description' => $normalized['description'],
                    'type' => $normalized['type'],
                    'calendar' => $normalized['calendar'],
                    'holiday' => $normalized['holiday'],
                ];
            }
        }

        return $result;
    }

    /*
     * --------------------------------------------------------------------------
     * ایجاد متد برای نام ماه های میلادی و قمری
     * --------------------------------------------------------------------------
     */
    private function getGregorianMonthName(int $month): ?string
    {
        $months = [
            1 => 'ژانویه',
            2 => 'فوریه',
            3 => 'مارس',
            4 => 'آوریل',
            5 => 'مه',
            6 => 'ژوئن',
            7 => 'ژوئیه',
            8 => 'اوت',
            9 => 'سپتامبر',
            10 => 'اکتبر',
            11 => 'نوامبر',
            12 => 'دسامبر',
        ];

        return $months[$month] ?? null;
    }

    private function getGregorianMonthNameEnglish(int $month): ?string
    {
        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        return $months[$month] ?? null;
    }

    private function getHijriMonthName(int $month): ?string
    {
        $months = [
            1 => 'محرم',
            2 => 'صفر',
            3 => 'ربیع‌الاول',
            4 => 'ربیع‌الثانی',
            5 => 'جمادی‌الاول',
            6 => 'جمادی‌الثانی',
            7 => 'رجب',
            8 => 'شعبان',
            9 => 'رمضان',
            10 => 'شوال',
            11 => 'ذی‌القعده',
            12 => 'ذی‌الحجه',
        ];

        return $months[$month] ?? null;
    }

    private function getHijriMonthNameArabic(int $month): ?string
    {
        $months = [
            1 => 'محرم',
            2 => 'صفر',
            3 => 'ربيع الأول',
            4 => 'ربيع الآخر',
            5 => 'جمادى الأولى',
            6 => 'جمادى الآخرة',
            7 => 'رجب',
            8 => 'شعبان',
            9 => 'رمضان',
            10 => 'شوال',
            11 => 'ذو القعدة',
            12 => 'ذو الحجة',
        ];

        return $months[$month] ?? null;
    }

    /*
     * |--------------------------------------------------------------------------
     * | GET /api/date/now
     * |--------------------------------------------------------------------------
     */

   
    public function now()
    {
        date_default_timezone_set('Asia/Tehran');

        $gregorianYear = (int) date('Y');
        $gregorianMonth = (int) date('m');
        $gregorianDay = (int) date('d');

        $gregorianDate = date('Y-m-d');
        $gregorianTime = date('H:i:s');
        $gregorianDateTime = date('Y-m-d H:i:s');

        $jalaliNow = Jalalian::now();

        $jalaliYear = (int) $jalaliNow->format('Y');
        $jalaliMonth = (int) $jalaliNow->format('m');
        $jalaliDay = (int) $jalaliNow->format('d');

        $jalaliDate = $jalaliNow->format('Y/m/d');
        $jalaliTime = date('H:i:s');
        $jalaliDateTime = $jalaliNow->format('Y/m/d H:i:s');

        $hijri = $this->gregorianToHijri($gregorianYear, $gregorianMonth, $gregorianDay);

        $hijriYear = $hijri['year'] ?? null;
        $hijriMonth = $hijri['month'] ?? null;
        $hijriDay = $hijri['day'] ?? null;
        $gregorianMonthName = $this->getGregorianMonthName($gregorianMonth);
        $gregorianMonthNameEnglish = $this->getGregorianMonthNameEnglish($gregorianMonth);

        $hijriMonthName = $hijriMonth !== null
            ? $this->getHijriMonthName($hijriMonth)
            : null;

        $hijriMonthNameArabic = $hijriMonth !== null
            ? $this->getHijriMonthNameArabic($hijriMonth)
            : null;

        $todayOccasions = [];

        if ($hijriMonth !== null && $hijriDay !== null) {
            $todayOccasions = $this->getCombinedOccasions(
                $jalaliMonth,
                $jalaliDay,
                $hijriMonth,
                $hijriDay
            );
        } else {
            $todayOccasions = $this->normalizeOccasions(
                $this->getJalaliOccasionsByDate($jalaliMonth, $jalaliDay),
                'jalali'
            );
        }

        jsonResponse([
            'status' => true,
            'message' => 'تاریخ و ساعت فعلی دریافت شد',
            'data' => [
                'jalali' => [
                    'date' => $jalaliDate,
                    'time' => $jalaliTime,
                    'datetime' => $jalaliDateTime,
                    'year' => $jalaliYear,
                    'month' => $jalaliMonth,
                    'day' => $jalaliDay,
                    'day_name' => $jalaliNow->format('%A'),
                    'month_name' => $jalaliNow->format('%B'),
                    'hour_12' => date('h'),
                    'hour_24' => date('H'),
                    'minute' => date('i'),
                    'second' => date('s'),
                    'am_pm' => date('A'),
                ],
                'gregorian' => [
                    'date' => $gregorianDate,
                    'time' => $gregorianTime,
                    'datetime' => $gregorianDateTime,
                    'year' => $gregorianYear,
                    'month' => $gregorianMonth,
                    'day' => $gregorianDay,
                    'month_name' => $gregorianMonthName,
                    'month_name_english' => $gregorianMonthNameEnglish,
                ],
                'hijri' => [
                    'available' => $hijri !== null,
                    'year' => $hijriYear,
                    'month' => $hijriMonth,
                    'day' => $hijriDay,
                    'month_farsi_name' => $hijriMonthName,
                    'month_arabic_name' => $hijriMonthNameArabic,
                    'formatted' => $hijri['formatted'] ?? null,
                ],
                'today_occasions' => [
                    'count' => count($todayOccasions),
                    'has_occasion' => count($todayOccasions) > 0,
                    'is_holiday' => $this->hasHoliday($todayOccasions),
                    'occasions' => $todayOccasions,
                ],
                'timezone' => 'Asia/Tehran'
            ]
        ]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | GET /api/date/today-events
     * |--------------------------------------------------------------------------
     */
    public function todayEvents()
    {
        date_default_timezone_set('Asia/Tehran');

        $gregorianYear = (int) date('Y');
        $gregorianMonth = (int) date('m');
        $gregorianDay = (int) date('d');

        $jalaliNow = Jalalian::now();

        $jalaliYear = (int) $jalaliNow->format('Y');
        $jalaliMonth = (int) $jalaliNow->format('m');
        $jalaliDay = (int) $jalaliNow->format('d');

        $hijri = $this->gregorianToHijri($gregorianYear, $gregorianMonth, $gregorianDay);

        $hijriYear = $hijri['year'] ?? null;
        $hijriMonth = $hijri['month'] ?? null;
        $hijriDay = $hijri['day'] ?? null;

        $occasions = [];
        $hijriDateKey = null;

        if ($hijriMonth !== null && $hijriDay !== null) {
            $occasions = $this->getCombinedOccasions(
                $jalaliMonth,
                $jalaliDay,
                $hijriMonth,
                $hijriDay
            );

            $hijriDateKey = $this->makeMonthDayKey($hijriMonth, $hijriDay);
        } else {
            $occasions = $this->normalizeOccasions(
                $this->getJalaliOccasionsByDate($jalaliMonth, $jalaliDay),
                'jalali'
            );
        }

        jsonResponse([
            'status' => true,
            'message' => 'مناسبت‌های امروز دریافت شد',
            'data' => [
                'jalali' => [
                    'year' => $jalaliYear,
                    'month' => $jalaliMonth,
                    'day' => $jalaliDay,
                    'formatted' => $jalaliNow->format('Y/m/d'),
                    'date_key' => $this->makeMonthDayKey($jalaliMonth, $jalaliDay),
                ],
                'hijri' => [
                    'available' => $hijri !== null,
                    'year' => $hijriYear,
                    'month' => $hijriMonth,
                    'day' => $hijriDay,
                    'formatted' => $hijri['formatted'] ?? null,
                    'date_key' => $hijriDateKey,
                ],
                'count' => count($occasions),
                'has_occasion' => count($occasions) > 0,
                'is_holiday' => $this->hasHoliday($occasions),
                'occasions' => $occasions
            ]
        ]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | GET /api/date/all-events
     * |--------------------------------------------------------------------------
     */
    public function allEvents()
    {
        $groupedJalaliOccasions = $this->loadJalaliOccasions();
        $groupedHijriOccasions = $this->loadHijriOccasions();

        $jalaliList = $this->flattenOccasions($groupedJalaliOccasions, 'jalali');
        $hijriList = $this->flattenOccasions($groupedHijriOccasions, 'hijri');

        jsonResponse([
            'status' => true,
            'message' => 'لیست مناسبت‌های شمسی و قمری دریافت شد',
            'count' => count($jalaliList) + count($hijriList),
            'data' => [
                'jalali' => [
                    'grouped' => $groupedJalaliOccasions,
                    'list' => $jalaliList,
                    'count' => count($jalaliList),
                ],
                'hijri' => [
                    'grouped' => $groupedHijriOccasions,
                    'list' => $hijriList,
                    'count' => count($hijriList),
                ],
            ]
        ]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | GET /api/date/events/{month}/{day}
     * |--------------------------------------------------------------------------
     * | دریافت مناسبت‌های یک روز شمسی
     */
    public function eventsByJalaliDate($month, $day)
    {
        $month = (int) $month;
        $day = (int) $day;

        if (!$this->validateJalaliMonthDay($month, $day)) {
            jsonResponse([
                'status' => false,
                'message' => 'تاریخ شمسی نامعتبر است',
                'data' => [
                    'month' => $month,
                    'day' => $day
                ]
            ], 422);
            return;
        }

        $occasions = $this->normalizeOccasions(
            $this->getJalaliOccasionsByDate($month, $day),
            'jalali'
        );

        jsonResponse([
            'status' => true,
            'message' => 'مناسبت‌های تاریخ شمسی دریافت شد',
            'data' => [
                'calendar' => 'jalali',
                'month' => $month,
                'day' => $day,
                'date_key' => $this->makeMonthDayKey($month, $day),
                'count' => count($occasions),
                'has_occasion' => count($occasions) > 0,
                'is_holiday' => $this->hasHoliday($occasions),
                'occasions' => $occasions
            ]
        ]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | GET /api/date/hijri-events/{month}/{day}
     * |--------------------------------------------------------------------------
     * | دریافت مناسبت‌های یک روز قمری
     */
    public function eventsByHijriDate($month, $day)
    {
        $month = (int) $month;
        $day = (int) $day;

        if (!$this->validateHijriMonthDay($month, $day)) {
            jsonResponse([
                'status' => false,
                'message' => 'تاریخ قمری نامعتبر است',
                'data' => [
                    'month' => $month,
                    'day' => $day
                ]
            ], 422);
            return;
        }

        $occasions = $this->normalizeOccasions(
            $this->getHijriOccasionsByDate($month, $day),
            'hijri'
        );

        jsonResponse([
            'status' => true,
            'message' => 'مناسبت‌های تاریخ قمری دریافت شد',
            'data' => [
                'calendar' => 'hijri',
                'month' => $month,
                'day' => $day,
                'date_key' => $this->makeMonthDayKey($month, $day),
                'count' => count($occasions),
                'has_occasion' => count($occasions) > 0,
                'is_holiday' => $this->hasHoliday($occasions),
                'occasions' => $occasions
            ]
        ]);
    }
}
