<?php


function makeDateKey($month, $day)
{
    return sprintf('%02d/%02d', (int)$month, (int)$day);
}

function loadOccasionsFile($calendar)
{
    $allowedCalendars = [
        'jalali' => __DIR__ . '/../date/occasions-jalali.php',
        'hijri'  => __DIR__ . '/../date/occasions_hijri.php',
    ];

    if (!isset($allowedCalendars[$calendar])) {
        return [];
    }

    $filePath = $allowedCalendars[$calendar];

    if (!file_exists($filePath)) {
        return [];
    }

    $data = require $filePath;

    return is_array($data) ? $data : [];
}

function getOccasionsByCalendarDate($calendar, $month, $day)
{
    $data = loadOccasionsFile($calendar);

    $key = makeDateKey($month, $day);

    if (!isset($data[$key])) {
        return [];
    }

    return is_array($data[$key]) ? $data[$key] : [];
}

function getJalaliOccasions($month, $day)
{
    return getOccasionsByCalendarDate('jalali', $month, $day);
}

function getHijriOccasions($month, $day)
{
    return getOccasionsByCalendarDate('hijri', $month, $day);
}

function normalizeOccasion($occasion, $calendar)
{
    return [
        'title' => $occasion['title'] ?? '',
        'description' => $occasion['description'] ?? '',
        'type' => $occasion['type'] ?? 'event',
        'calendar' => $occasion['calendar'] ?? $calendar,
        'holiday' => isset($occasion['holiday']) ? (bool)$occasion['holiday'] : false,
    ];
}

function normalizeOccasionsList($occasions, $calendar)
{
    $result = [];

    foreach ($occasions as $occasion) {
        if (is_array($occasion)) {
            $result[] = normalizeOccasion($occasion, $calendar);
        }
    }

    return $result;
}

function getAllOccasionsForDay($jalaliMonth, $jalaliDay, $hijriMonth, $hijriDay)
{
    $jalaliOccasions = getJalaliOccasions($jalaliMonth, $jalaliDay);
    $hijriOccasions = getHijriOccasions($hijriMonth, $hijriDay);

    $jalaliOccasions = normalizeOccasionsList($jalaliOccasions, 'jalali');
    $hijriOccasions = normalizeOccasionsList($hijriOccasions, 'hijri');

    return array_merge($jalaliOccasions, $hijriOccasions);
}

function hasHolidayOccasion($occasions)
{
    foreach ($occasions as $occasion) {
        if (!empty($occasion['holiday'])) {
            return true;
        }
    }

    return false;
}

