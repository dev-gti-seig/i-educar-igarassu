<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportIgarassuDataFromXlsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:igarassu-data {filename}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa os dados da Secretaria Municipal de Educação de Igarassu através de um arquivo XLS estruturado';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $filename = './database/xlsx/' . $this->argument('filename');

            if(file_exists($filename)) {
                $this->info('File exists');
            } else {
                $this->error('File not exists');
            }

        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
