<?php
require_once(__DIR__ . '/../Models/ApiService.php');
require_once(__DIR__ . '/../Core/CSRF.php');


class ApiServiceController extends ApiService
{


   public static function get_status_color($rec){

     if($rec["current_status"] === "online"){
        return ["class" => "success", "color" => "green"];
     }

      if($rec["current_status"] === "slow"){
        return ["class" => "warning", "color" => "yellow"];
      }


       if($rec["current_status"] === "failed"){
        return ["class" => "danger", "color" => "red"];
     }

      if($rec["current_status"] === "unknown"){
        return ["class" => "secondary", "color" => "grey"];
     }
     
   }

    public static function all_services_available()
    {

        return [

            [
                "api_service_name" => "API ONE",
                "current_status" => "online",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],


            [
                "api_service_name" => "API TWO",
                "current_status" => "slow",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

            [
                "api_service_name" => "API THREE",
                "current_status" => "failed",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],


            [
                "api_service_name" => "API FOUR",
                "current_status" => "unknown",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

            [
                "api_service_name" => "API FIVE",
                "current_status" => "unknown",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

        ];
    }
}
