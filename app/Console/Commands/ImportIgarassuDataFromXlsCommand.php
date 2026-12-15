<?php

namespace App\Console\Commands;

use App\Models\LegacyInstitution;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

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

            // TODO: Adicionar validação para a inexistência de arquivo.
            if (file_exists($filename)) {
                $this->info('File exists');
            } else {
                $this->error('File not exists');
            }

            $successCount = 0;
            $skippedCount = 0;
            $errorCount = 0;
            $spreadsheet = IOFactory::load($filename);

            $educationLevelsCreation = $this->importEducationLevels($spreadsheet);
            $successCount += $educationLevelsCreation['success'];
            $skippedCount += $educationLevelsCreation['skipped'];
            $errorCount += $educationLevelsCreation['error'];

            $educationTypesCreation = $this->importEducationTypes($spreadsheet);
            $successCount += $educationTypesCreation['success'];
            $skippedCount += $educationTypesCreation['skipped'];
            $errorCount += $educationTypesCreation['error'];

            $regimeTypesCreation = $this->importRegimeTypes($spreadsheet);
            $successCount += $regimeTypesCreation['success'];
            $skippedCount += $regimeTypesCreation['skipped'];
            $errorCount += $regimeTypesCreation['error'];

            $classTypesCreation = $this->importClassTypes($spreadsheet);
            $successCount += $classTypesCreation['success'];
            $skippedCount += $classTypesCreation['skipped'];
            $errorCount += $classTypesCreation['error'];

            $this->info("Records created succesfully: {$successCount} | Skipped records: {$skippedCount} | Error records: {$errorCount}");
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }

    // Importando tipos de turma.
    private function importClassTypes(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('TiposDeTurma');
        $activeSheet = $spreadsheet->getActiveSheet();
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($activeSheet->getRowIterator(2) as $row) {
            $cellIteratopr = $row->getCellIterator();
            $cellIteratopr->setIterateOnlyExistingCells(true);

            $lineData = [];
            foreach ($cellIteratopr as $cell) {
                $value = $cell->getValue();
                if ($value !== null && trim((string) $value) !== '') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $lineData['A'] ?? null;

            $classTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => ucwords($name),
                'sgl_tipo' => ucwords($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['id'])->id,
            ];
            
            if(\App\Models\LegacySchoolClassType::where($classTypeData)->exists()) {
               $skippedCount++;
               continue;
            }
            
            DB::table('pmieducar.turma_tipo')->insert([
                ...$classTypeData,
                'data_cadastro' => now(),
            ]);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }


    // Importando tipos de regimes.
    private function importRegimeTypes(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('TiposDeRegime');
        $activeSheet = $spreadsheet->getActiveSheet();
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($activeSheet->getRowIterator(2) as $row) {
            $cellIteratopr = $row->getCellIterator();
            $cellIteratopr->setIterateOnlyExistingCells(true);

            $lineData = [];
            foreach ($cellIteratopr as $cell) {
                $value = $cell->getValue();
                if ($value !== null && trim((string) $value) !== '') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $lineData['A'] ?? null;

            $regimeTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => ucwords($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['id'])->id,
            ];
            
            if(\App\Models\LegacyEducationType::where($regimeTypeData)->exists()) {
               $skippedCount++;
               continue;
            }
            
            DB::table('pmieducar.tipo_regime')->insert([
                ...$regimeTypeData,
                'data_cadastro' => now(),
            ]);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    // Importando tipos de ensino.
    private function importEducationTypes(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('TiposDeEnsino');
        $activeSheet = $spreadsheet->getActiveSheet();
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($activeSheet->getRowIterator(2) as $row) {
            $cellIteratopr = $row->getCellIterator();
            $cellIteratopr->setIterateOnlyExistingCells(true);

            $lineData = [];
            foreach ($cellIteratopr as $cell) {
                $value = $cell->getValue();
                if ($value !== null && trim((string) $value) !== '') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $lineData['A'] ?? null;

            $educationTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => ucwords($name),
                'ativo' => 1,
                'atividade_complementar' => 0,
                'ref_cod_instituicao' => LegacyInstitution::first(['id'])->id,
            ];
            
            if(\App\Models\LegacyEducationType::where($educationTypeData)->exists()) {
               $skippedCount++;
               continue;
            }
            
            DB::table('pmieducar.tipo_ensino')->insert([
                ...$educationTypeData,
                'data_cadastro' => now(),
            ]);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    // Importando níveis de ensino.
    private function importEducationLevels(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('NiveisDeEnsino');
        $activeSheet = $spreadsheet->getActiveSheet();
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($activeSheet->getRowIterator(2) as $row) {
            $cellIteratopr = $row->getCellIterator();
            $cellIteratopr->setIterateOnlyExistingCells(true);

            $lineData = [];
            foreach ($cellIteratopr as $cell) {
                $value = $cell->getValue();
                if ($value !== null && trim((string) $value) !== '') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $lineData['A'] ?? null;

            $educationLevelData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_nivel' => ucwords($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['id'])->id,
            ];
            
            if(\App\Models\LegacyEducationLevel::where($educationLevelData)->exists()) {
               $skippedCount++;
               continue;
            }
            
            DB::table('pmieducar.nivel_ensino')->insert([
                ...$educationLevelData,
                'data_cadastro' => now(),
            ]);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }
}
