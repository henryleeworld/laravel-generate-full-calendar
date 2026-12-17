<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Support\Carbon;
use Mralston\LaravelFullcalendar\Facades\Calendar;

class FullCalendarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = [];

        $events[] = Calendar::event(
            __('Taiwan National Day'), //event title
            false, //full day event?
            Carbon::parse(now()->year . '-10-10')->startOfDay(), //start time (you can also use Carbon instead of DateTime)
            Carbon::parse(now()->year . '-10-12')->endOfDay(), //end time (you can also use Carbon instead of DateTime)
	        0 //optionally, you can specify an event ID
        );

        $calendar = Calendar::addEvents($events)
        ->setOptions([
            'locale' => str_replace('_', '-', strtolower(app()->getLocale())),
            'timeZone' => config('app.timezone'),
            'allDayText' => __('All Day'),
            'buttonText' => [
                'today' => __('Today'),
                'month' => __('Month'),
                'week' => __('Week'),
                'day' => __('Day'),
                'list' => __('List'),
            ],
            'displayEventTime' => true,
            'firstDay' => 0,
            'headerToolbar' => [
                'end' => 'today prev,next dayGridMonth timeGridWeek timeGridDay'
            ],
            'initialView' => 'timeGridWeek',
            'selectable' => true
        ]);
        $calendar->setId('1');
        $calendar->setCallbacks([
            'select' => 'function(selectionInfo){}',
            'eventClick' => 'function(event){}'
        ]);

        return view('calendar', compact('calendar'));
    }
}
