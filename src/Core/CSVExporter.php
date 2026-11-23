<?php


require_once __DIR__ . '/../../libs/thephpleague-csv-9.29.0/autoload.php';

use League\Csv\Writer;



class CSVExporter extends Writer{



public static function export($record){



$csv = Writer::from('php://temp', 'r+');

// Add column headings
$csv->insertOne($record['header']);

// Insert database records
$csv->insertAll($record['data']);

// Trigger automatic browser download
$csv->download($record['filename'].'-export.csv');

redirect('/monitoring-history');


}






}