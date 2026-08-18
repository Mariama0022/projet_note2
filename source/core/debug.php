<?php

class Debug
{
    private static $logFile = __DIR__ . '/../../debug.log';

    public static function dump($var, $die = false)
    {
        echo '<pre style="background:#1e1e1e;color:#9cdcfe;padding:12px;border-radius:6px;font-size:13px;">';
        var_dump($var);
        echo '</pre>';

        if ($die) {
            die();
        }
    }

  
    public static function log($message)
    {
        $date = date('Y-m-d H:i:s');
        file_put_contents(self::$logFile, "[$date] $message" . PHP_EOL, FILE_APPEND);
    }

  
    public static function logSql($sql, $params = [])
    {
        $message = "SQL: $sql";
        if (!empty($params)) {
            $message .= " | Params: " . json_encode($params);
        }
        self::log($message);
    }

    
    public static function logException($exception)
    {
        $message = "EXCEPTION: " . $exception->getMessage()
            . " | Fichier: " . $exception->getFile()
            . " | Ligne: " . $exception->getLine();
        self::log($message);
    }
}