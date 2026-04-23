<?php

namespace App\DB;

class DbFactory {
    public static function create(array $options) {
        if(!array_key_exists('driver', $options)) {
            throw new \InvalidArgumentException("Missing 'driver' option");
        }
        $dsn = '';

        switch ($options['driver']) {
            case 'mysql':
                $dsn = "mysql:host={$options['host']};dbname={$options['dbname']}";
                break;
            default:
                throw new \InvalidArgumentException("Unsupported driver: {$options['driver']}");
        }
        $options['dsn'] = $dsn;
        return DbPdo::getInstance($options);
    }
}