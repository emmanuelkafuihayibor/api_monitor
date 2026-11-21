# CTSI_spain_internship_api_monitor


/usr/bin/php /home/tac7/Desktop/api_monitor/cmd/run_service_checker.php


1. sudo nano crontab -e
2. add
* * * * * /usr/bin/php /home/tac7/Desktop/api_monitor/cmd/run_service_checker.php >> /home/tac7/Desktop/api_monitor/logs/cron.log 2>&1