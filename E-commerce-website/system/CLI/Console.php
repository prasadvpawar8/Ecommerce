<?php

namespace CodeIgniter\CLI;

class Console
{
    public function run($argv = [])
    {
        if (empty($argv) || count($argv) < 2) {
            $this->showHelp();
            return;
        }

        $command = $argv[1] ?? null;

        if ($command === 'serve') {
            $this->serveCommand($argv);
        } else {
            echo "Unknown command: {$command}\n";
        }
    }

    protected function serveCommand($argv)
    {
        $host = $argv[2] ?? 'localhost';
        $port = $argv[3] ?? '8080';

        echo "Starting CodeIgniter development server...\n";
        echo "Server running at http://{$host}:{$port}\n";
        echo "Press Ctrl+C to stop\n";

        $command = "php -S {$host}:{$port} -t " . ROOTPATH . 'public/';
        system($command);
    }

    protected function showHelp()
    {
        echo "CodeIgniter v4 CLI\n";
        echo "Available commands:\n";
        echo "  serve              Start the development server\n";
        echo "  migrate            Run database migrations\n";
        echo "  db:seed            Seed the database\n";
    }
}
