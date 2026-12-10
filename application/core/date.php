<?php
function format_date($date,$format){
  return \Carbon\Carbon::parse($date)->locale('fr')->isoFormat($format);
}

function date_time2date($date){
  return explode(' ',$date)[0];
}

function format_duration($duration){
  return \Carbon\CarbonInterval::createFromFormat('H:i:s', $duration)->locale('fr')->forHumans();
}

function time_to($date){
  return \Carbon\Carbon::parse($date)->locale('fr')->diffForHumans(\Carbon\Carbon::now(),
   \Carbon\CarbonInterface::DIFF_ABSOLUTE); 
}

function start_of_month($date){
  return \Carbon\Carbon::parse($date)->startOfMonth()->toDateString();
}

function end_of_month($date){
  return \Carbon\Carbon::parse($date)->endOfMonth()->toDateString();
}

function next_day($date){
  return \Carbon\Carbon::parse($date)->addDay()->toDateString();
}

function previous_day($date){
  return \Carbon\Carbon::parse($date)->subDay()->toDateString();
}

function week_in_month($date){
  return  \Carbon\Carbon::parse($date)->weekNumberInMonth;
}

function has_passed($date){
  if (defined('DEBUG_PASSED')) return DEBUG_PASSED;
  return new DateTime()>= new DateTime($date);
}
 ?>
