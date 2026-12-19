<?php

namespace App\Support;

use App\Models\Concert;
use Illuminate\Support\Carbon;

/** "Add to calendar" links: Google Calendar URL and an .ics file (iPhone, Outlook, any calendar app). */
final class ConcertCalendar
{
    private const TIMEZONE = 'America/Santiago';

    private const DEFAULT_HOURS = 3;

    public static function googleUrl(Concert $concert): string
    {
        $dates = $concert->time
            ? self::start($concert)->format('Ymd\THis').'/'.self::start($concert)->addHours(self::DEFAULT_HOURS)->format('Ymd\THis')
            : $concert->date->format('Ymd').'/'.$concert->date->copy()->addDay()->format('Ymd');

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $concert->name,
            'dates' => $dates,
            'ctz' => self::TIMEZONE,
            'location' => self::location($concert),
            'details' => self::details($concert),
        ], '', '&', PHP_QUERY_RFC3986);
    }

    public static function ics(Concert $concert): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Frozen Rites//Conciertos//ES',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:concierto-'.$concert->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
        ];

        if ($concert->time) {
            // UTC avoids shipping a VTIMEZONE block and still lands at the right local hour.
            $lines[] = 'DTSTART:'.self::start($concert)->utc()->format('Ymd\THis\Z');
            $lines[] = 'DTEND:'.self::start($concert)->addHours(self::DEFAULT_HOURS)->utc()->format('Ymd\THis\Z');
        } else {
            $lines[] = 'DTSTART;VALUE=DATE:'.$concert->date->format('Ymd');
            $lines[] = 'DTEND;VALUE=DATE:'.$concert->date->copy()->addDay()->format('Ymd');
        }

        $lines[] = 'SUMMARY:'.self::escape($concert->name);
        $lines[] = 'LOCATION:'.self::escape(self::location($concert));
        $lines[] = 'DESCRIPTION:'.self::escape(self::details($concert));
        $lines[] = 'URL:'.route('conciertos.show', $concert);
        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", array_map(self::fold(...), $lines))."\r\n";
    }

    private static function start(Concert $concert): Carbon
    {
        return Carbon::parse($concert->date->format('Y-m-d').' '.$concert->time, self::TIMEZONE);
    }

    private static function location(Concert $concert): string
    {
        return collect([$concert->venue, $concert->city, 'Chile'])->filter()->implode(', ');
    }

    private static function details(Concert $concert): string
    {
        return collect([
            $concert->tickets_url ? 'Entradas: '.$concert->tickets_url : null,
            'Más info: '.route('conciertos.show', $concert),
        ])->filter()->implode("\n");
    }

    private static function escape(string $text): string
    {
        return str_replace(['\\', ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], $text);
    }

    /** RFC 5545: lines longer than 75 octets continue on the next line, prefixed by a space. */
    private static function fold(string $line): string
    {
        if (strlen($line) <= 75) {
            return $line;
        }

        $chunks = [];
        while (strlen($line) > 75) {
            $cut = 75;
            // Do not split a multibyte UTF-8 character.
            while ($cut > 0 && (ord($line[$cut]) & 0xC0) === 0x80) {
                $cut--;
            }
            $chunks[] = substr($line, 0, $cut);
            $line = ' '.substr($line, $cut);
        }
        $chunks[] = $line;

        return implode("\r\n", $chunks);
    }
}
