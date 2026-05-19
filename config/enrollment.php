<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Reminder schedule (days before enrollment closes)
    |--------------------------------------------------------------------------
    |
    | On each matching calendar day, employees who have not submitted their
    | enrollment receive one email. Use 0 for "closes today" / last day.
    |
    */
    'reminder_days_before_close' => array_map('intval', array_filter(array_map('trim', explode(',', env('ENROLLMENT_REMINDER_DAYS', '7,3,1,0'))))),

];
