<?php

namespace App\Database\Connectors;

use Illuminate\Database\Connectors\MySqlConnector;

class WindowsNamedPipeMySqlConnector extends MySqlConnector
{
    /**
     * Get the DSN string for a socket configuration.
     *
     * On Windows, named pipes require host=. to be specified.
     *
     * @param  array  $config
     * @return string
     */
    protected function getSocketDsn(array $config): string
    {
        $socket = $config['unix_socket'];
        
        // Check if this is a Windows named pipe (starts with \\.\pipe\)
        if (str_starts_with($socket, '\\\\.\\pipe\\') || str_starts_with($socket, '\\.\pipe\\')) {
            return "mysql:host=.;unix_socket={$socket};dbname={$config['database']}";
        }
        
        // Standard Unix socket
        return "mysql:unix_socket={$socket};dbname={$config['database']}";
    }
}