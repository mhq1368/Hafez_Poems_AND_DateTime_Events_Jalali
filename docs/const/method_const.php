<?php
class methods
{
    public static function ResponseBaseUrl()
    {
        return '{
    "status": true,
    "message": "Welcome to API",
    "routes": [
        "GET /api/fal",
        "GET /api/fals",
        "GET /api/fal/{id}",
        "GET /api/date/now",
        "GET /api/date/today-events",
        "GET /api/date/all-events",
        "GET /api/date/events/{month}/{day}"
]}';
    }

    public static function ResponseDateNow()
    {
        return '{
  "status": true,
  "message": "تاریخ و ساعت فعلی دریافت شد",
  "data": {
    "jalali": {
      "date": "1404/03/06",
      "time": "14:25:10",
      "datetime": "1404/03/06 14:25:10",
      "year": 1404,
      "month": 3,
      "day": 6,
      "day_name": "سه‌شنبه",
      "month_name": "خرداد"
    },
    "gregorian": {
      "date": "2025-05-27",
      "time": "14:25:10",
      "datetime": "2025-05-27 14:25:10",
      "year": 2025,
      "month": 5,
      "day": 27
    },
    "today_occasions": {
      "count": 0,
      "has_occasion": false,
      "is_holiday": false,
      "occasions": []
    },
    "timezone": "Asia/Tehran"
  }
}';
    }

    public static function ResponseTodayEvents()
    {
        return '{
  "status": true,
  "message": "مناسبت‌های امروز دریافت شد",
  "data": {
    "jalali": {
      "year": 1404,
      "month": 3,
      "day": 6,
      "formatted": "1404/03/06",
      "date_key": "03/06"
    },
    "count": 1,
    "has_occasion": true,
    "is_holiday": false,
    "occasions": [
      {
        "title": "عنوان مناسبت",
        "description": "توضیحات مناسبت",
        "type": "event",
        "calendar": "jalali",
        "holiday": false
      }
    ]
  }
}';
    }

    public static function ResponseAllEvents()  {
        return '{
  "status": true,
  "message": "لیست مناسبت‌های شمسی و قمری دریافت شد",
  "count": 120,
  "data": {
    "jalali": {
      "grouped": {},
      "list": [],
      "count": 80
    },
    "hijri": {
      "grouped": {},
      "list": [],
      "count": 40
    }
  }
}';
    }

    public static function ResponseSuccessJalaliEvents()  {
        return '{
  "status": true,
  "message": "مناسبت‌های تاریخ شمسی دریافت شد",
  "data": {
    "calendar": "jalali",
    "month": 1,
    "day": 1,
    "date_key": "01/01",
    "count": 1,
    "has_occasion": true,
    "is_holiday": true,
    "occasions": [
      {
        "title": "نوروز",
        "description": "آغاز سال نو شمسی",
        "type": "national",
        "calendar": "jalali",
        "holiday": true
      }
    ]
  }
}';
    }
    public static function ResponeErrorJalaliEvents()  {
        return '{
  "status": false,
  "message": "تاریخ شمسی نامعتبر است",
  "data": {
    "month": 13,
    "day": 1
  }
}';
    }

    public static function intro(){
      return <<<TEXT
      این API به منظور استفاده کاربران جهت استخراج تاریخ و مناسبت های شمسی و قمری راه اندازی گردیده است. این نسخه ی آزمایشی API میباشد و برای استفاده رایگان توسعه دهندگان بسیار کاربردی می باشد.هر IP میتواند 100 درخواست در هر 1 دقیقه ارسال نماید.
      
      TEXT;
      
    }
}
?>