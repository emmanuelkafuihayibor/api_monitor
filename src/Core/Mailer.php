<?php

use PHPMailer\PHPMailer\PHPMailer;

 require_once(__DIR__.'/../../config/SecretsParser.php');

require_once __DIR__ . '/../../libs/PHPMailer7.2.0/src/Exception.php';
require_once __DIR__ . '/../../libs/PHPMailer7.2.0/src/PHPMailer.php';
require_once __DIR__ . '/../../libs/PHPMailer7.2.0/src/SMTP.php';

class Mailer extends PHPMailer
{
    /**
     * Initialize SMTP configuration.
     */
    public function __construct(bool $exceptions = false)
    {
        parent::__construct($exceptions);

        $sec_parser = new SecretsParser();
        $mail_conf = SecretsParser::get_mailer_secrets();
    

        $this->isSMTP();

        $this->Host       = $mail_conf['MAIL_HOST'] ?? '';
        $this->SMTPAuth   = true;
        $this->Username   = $mail_conf['MAIL_USER'] ?? '';
        $this->Password   = $mail_conf['MAIL_PWD'] ?? '';

        $this->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->Port       = (int) ($mail_conf['MAIL_PORT'] ?? 587);

        $this->setFrom(
            $mail_conf['MAIL_FROM_ADDRESS'] ?? '',
            $mail_conf['MAIL_FROM_NAME'] ?? 'API Monitor'
        );

        $this->isHTML(true);
        $this->CharSet = 'UTF-8';
    }


    /**
     * Escape HTML values.
     */
    private function escape($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }


    /**
     * Common email layout.
     */
    private function emailLayout(
        string $title,
        string $status,
        string $statusColor,
        string $statusBackground,
        string $message,
        array $data
    ): string {

        $serviceName = $this->escape($data['service_name'] ?? 'Unknown Service');
        $serviceUrl = $this->escape($data['service_url'] ?? 'N/A');
        $checkedAt = $this->escape($data['checked_at'] ?? date('Y-m-d H:i:s'));
        $responseTime = $this->escape($data['response_time'] ?? 'N/A');
        $statusCode = $this->escape($data['status_code'] ?? 'N/A');
        $errorMessage = $this->escape($data['error_message'] ?? 'N/A');
        $dashboardUrl = $this->escape($data['dashboard_url'] ?? '#');
        $date = date('Y');

        $errorSection = '';

        if (!empty($data['error_message'])) {
            $errorSection = <<<HTML
            <tr>
                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                    Error Details
                </td>
                <td align="right" style="padding: 15px 20px; font-size: 13px; color: #b91c1c;">
                    {$errorMessage}
                </td>
            </tr>
            HTML;
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #f4f6fa;
    font-family: Arial, Helvetica, sans-serif;
    color: #1f2937;
">

<table width="100%" cellpadding="0" cellspacing="0"
       style="background-color: #f4f6fa; padding: 35px 10px;">

    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0"
                   style="
                       max-width: 600px;
                       width: 100%;
                       background-color: #ffffff;
                       border-radius: 12px;
                       overflow: hidden;
                       border: 1px solid #e5e7eb;
                   ">

                <!-- Header -->
                <tr>
                    <td style="
                        padding: 25px 30px;
                        background-color: #111827;
                        color: #ffffff;
                    ">
                        <h2 style="margin: 0; font-size: 21px;">
                            API Monitor
                        </h2>

                        <p style="
                            margin: 7px 0 0;
                            font-size: 13px;
                            color: #9ca3af;
                        ">
                            Automated Service Monitoring
                        </p>
                    </td>
                </tr>

                <!-- Notification -->
                <tr>
                    <td style="padding: 35px 30px 15px;">

                        <span style="
                            display: inline-block;
                            padding: 8px 14px;
                            border-radius: 30px;
                            background-color: {$statusBackground};
                            color: {$statusColor};
                            font-size: 12px;
                            font-weight: bold;
                        ">
                            {$status}
                        </span>

                        <h1 style="
                            margin: 20px 0 12px;
                            font-size: 25px;
                            color: #111827;
                        ">
                            {$title}
                        </h1>

                        <p style="
                            margin: 0;
                            font-size: 14px;
                            line-height: 1.8;
                            color: #6b7280;
                        ">
                            {$message}
                        </p>

                    </td>
                </tr>

                <!-- Service Information -->
                <tr>
                    <td style="padding: 15px 30px 30px;">

                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="
                                   background-color: #f9fafb;
                                   border: 1px solid #e5e7eb;
                                   border-radius: 8px;
                               ">

                            <tr>
                                <td colspan="2" style="
                                    padding: 18px 20px;
                                    border-bottom: 1px solid #e5e7eb;
                                ">
                                    <strong style="font-size: 15px;">
                                        Service Information
                                    </strong>
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                                    Service Name
                                </td>
                                <td align="right" style="padding: 15px 20px; font-size: 13px; font-weight: bold;">
                                    {$serviceName}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                                    Service URL
                                </td>
                                <td align="right" style="padding: 15px 20px; font-size: 13px;">
                                    {$serviceUrl}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                                    Response Time
                                </td>
                                <td align="right" style="padding: 15px 20px; font-size: 13px; font-weight: bold;">
                                    {$responseTime}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                                    HTTP Status Code
                                </td>
                                <td align="right" style="padding: 15px 20px; font-size: 13px; font-weight: bold;">
                                    {$statusCode}
                                </td>
                            </tr>

                            {$errorSection}

                            <tr>
                                <td style="padding: 15px 20px; font-size: 13px; color: #6b7280;">
                                    Last Checked
                                </td>
                                <td align="right" style="padding: 15px 20px; font-size: 13px;">
                                    {$checkedAt}
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

                <!-- Dashboard Button -->
                <tr>
                    <td align="center" style="padding: 0 30px 35px;">

                        <a href="{$dashboardUrl}" style="
                            display: inline-block;
                            padding: 14px 28px;
                            background-color: #4f46e5;
                            color: #ffffff;
                            text-decoration: none;
                            border-radius: 7px;
                            font-size: 14px;
                            font-weight: bold;
                        ">
                            View Monitoring Dashboard
                        </a>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" style="
                        padding: 22px 30px;
                        background-color: #f9fafb;
                        border-top: 1px solid #e5e7eb;
                    ">

                        <p style="
                            margin: 0;
                            font-size: 12px;
                            color: #9ca3af;
                        ">
                            This is an automated notification from API Monitor.
                        </p>

                        <p style="
                            margin: 8px 0 0;
                            font-size: 12px;
                            color: #9ca3af;
                        ">
                            &copy; ($date) API Monitor. All rights reserved.
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>
HTML;
    }


    /**
     * Service UP notification.
     */
    public function serviceUpTemplate(array $data): string
    {
        return $this->emailLayout(
            'Your Service Is Back Online!',
            'SERVICE OPERATIONAL',
            '#15803d',
            '#dcfce7',
            'Good news! The monitored service is responding successfully again. Our monitoring system has detected that the service has recovered and is now operational.',
            $data
        );
    }


    /**
     * Service DOWN notification.
     */
    public function serviceDownTemplate(array $data): string
    {
        return $this->emailLayout(
            'Service Is Currently Unavailable!',
            'SERVICE DOWN',
            '#b91c1c',
            '#fee2e2',
            'We detected a problem with one of your monitored services. The service is currently not responding as expected. Please investigate the issue to restore normal operation.',
            $data
        );
    }
}