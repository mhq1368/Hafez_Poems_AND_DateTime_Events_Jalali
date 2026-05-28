<?php
class ConstStrings
{
    public const baseUrl = 'https://api.qassabi.ir/api';

    // Date API URLs

    public const title = 'مستندات API تاریخ و مناسبت ها';

    public const dateNow = '/date/now';

    public const todayEvents = '/date/today-events';

    public const allEvents = '/date/all-events';

    public const jalaliEvents = '/date/events/{month}/{day}';

    public const samplejalaliEvents = '/date/events/1/1';

    // Faal Api URLs

    public const faaltitle = 'مستندات API فال حافظ';

    public const faals = 'تمامی اشعار حافظ';

    public const faal = 'شعر تصادفی';

    public const faalid = 'شعر با شناسه';

    public const faalpoemsrandom = 'دریافت فال (شعر) تصادفی';

    public const faalpoems = 'دریافت تمامی اشعار خواجه حافظ شیرازی';

    public const faalpoemsid = 'دریافت شعری خاص از خواجه حافظ شیرازی با شناسه';

    public const faalurl = '/fal';

    public const faalsurl = '/fals';

    public const faalidurl = '/fal/{id}';
}

?>