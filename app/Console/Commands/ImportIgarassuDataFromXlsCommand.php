<?php

namespace App\Console\Commands;

use App\Models\LegacyInstitution;
use DateTime;
use Illuminate\Console\Command;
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

            if (!file_exists($filename)) {
                $this->error('File not exists');
                return 1;
            }

            $successCount = 0;
            $skippedCount = 0;
            $errorCount = 0;
            $spreadsheet = IOFactory::load($filename);

            DB::beginTransaction();

            $educationLevelsCreation = $this->importEducationLevels($spreadsheet);
            $successCount += $educationLevelsCreation['success'];
            $skippedCount += $educationLevelsCreation['skipped'];
            $errorCount += $educationLevelsCreation['error'];

            $this->info("Níveis de educação criados com sucesso: {$educationLevelsCreation['success']} | Níveis de educação ignorados: {$educationLevelsCreation['skipped']} | Níveis de educação com erro: {$educationLevelsCreation['error']}");

            $educationTypesCreation = $this->importEducationTypes($spreadsheet);
            $successCount += $educationTypesCreation['success'];
            $skippedCount += $educationTypesCreation['skipped'];
            $errorCount += $educationTypesCreation['error'];

            $this->info("Tipos de educação criados com sucesso: {$educationTypesCreation['success']} | Tipos de educação ignorados: {$educationTypesCreation['skipped']} | Tipos de educação com erro: {$educationTypesCreation['error']}");

            $regimeTypesCreation = $this->importRegimeTypes($spreadsheet);
            $successCount += $regimeTypesCreation['success'];
            $skippedCount += $regimeTypesCreation['skipped'];
            $errorCount += $regimeTypesCreation['error'];

            $this->info("Tipos de regime criados com sucesso: {$regimeTypesCreation['success']} | Tipos de regime ignorados: {$regimeTypesCreation['skipped']} | Tipos de regime com erro: {$regimeTypesCreation['error']}");

            $classTypesCreation = $this->importClassTypes($spreadsheet);
            $successCount += $classTypesCreation['success'];
            $skippedCount += $classTypesCreation['skipped'];
            $errorCount += $classTypesCreation['error'];

            $this->info("Tipos de classe criados com sucesso: {$classTypesCreation['success']} | Tipos de classe ignorados: {$classTypesCreation['skipped']} | Tipos de classe com erro: {$classTypesCreation['error']}");

            $stageTypesCreation = $this->importStages($spreadsheet);
            $successCount += $stageTypesCreation['success'];
            $skippedCount += $stageTypesCreation['skipped'];
            $errorCount += $stageTypesCreation['error'];

            $this->info("Tipos de etapa criados com sucesso: {$stageTypesCreation['success']} | Tipos de etapa ignorados: {$stageTypesCreation['skipped']} | Tipos de etapa com erro: {$stageTypesCreation['error']}");

            $coursesCreation = $this->importCourses($spreadsheet);
            $successCount += $coursesCreation['success'];
            $skippedCount += $coursesCreation['skipped'];
            $errorCount += $coursesCreation['error'];

            $this->info("Cursos criados com sucesso: {$coursesCreation['success']} | Cursos ignorados: {$coursesCreation['skipped']} | Cursos com erro: {$coursesCreation['error']}");

            $rolesCreation = $this->importRoles($spreadsheet);
            $successCount += $rolesCreation['success'];
            $skippedCount += $rolesCreation['skipped'];
            $errorCount += $rolesCreation['error'];

            $this->info("Funções criadas com sucesso: {$rolesCreation['success']} | Funções ignoradas: {$rolesCreation['skipped']} | Funções com erro: {$rolesCreation['error']}");

            $phisicalPeopleCreation = $this->importPhisicalPeople($spreadsheet);
            $successCount += $phisicalPeopleCreation['success'];
            $skippedCount += $phisicalPeopleCreation['skipped'];
            $errorCount += $phisicalPeopleCreation['error'];

            $this->info("Pessoas físicas criadas com sucesso: {$phisicalPeopleCreation['success']} | Pessoas físicas ignoradas: {$phisicalPeopleCreation['skipped']} | Pessoas físicas com erro: {$phisicalPeopleCreation['error']}");

            $employeeRoleCreation = $this->importEmployeeBinds($spreadsheet);
            $successCount += $employeeRoleCreation['success'];
            $skippedCount += $employeeRoleCreation['skipped'];
            $errorCount += $employeeRoleCreation['error'];

            $this->info("Vínculos de servidores criados com sucesso: {$employeeRoleCreation['success']} | Vínculos de servidores ignorados: {$employeeRoleCreation['skipped']} | Vínculos de servidores com erro: {$employeeRoleCreation['error']}");

            $legalEntityCreation = $this->importLegalEntities($spreadsheet);
            $successCount += $legalEntityCreation['success'];
            $skippedCount += $legalEntityCreation['skipped'];
            $errorCount += $legalEntityCreation['error'];

            $this->info("Pessoas Jurídicas criadas com sucesso: {$legalEntityCreation['success']} | Pessoas Jurídicas ignoradas: {$legalEntityCreation['skipped']} | Pessoas Jurídicas com erro: {$legalEntityCreation['error']}");

            $schoolCreation = $this->importSchools($spreadsheet);
            $successCount += $schoolCreation['success'];
            $skippedCount += $schoolCreation['skipped'];
            $errorCount += $schoolCreation['error'];

            $this->info("Escolas criadas com sucesso: {$schoolCreation['success']} | Escolas ignoradas: {$schoolCreation['skipped']} | Escolas com erro: {$schoolCreation['error']}");

            $seriesCreation = $this->importSeries($spreadsheet);
            $successCount += $seriesCreation['success'];
            $skippedCount += $seriesCreation['skipped'];
            $errorCount += $seriesCreation['error'];

            $this->info("Séries criadas com sucesso: {$seriesCreation['success']} | Séries ignoradas: {$seriesCreation['skipped']} | Séries com erro: {$seriesCreation['error']}");
            DB::commit();
            $this->info("Registros criados com sucesso: {$successCount} | Registros ignorados: {$skippedCount} | Registros com erro: {$errorCount}");
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            DB::rollBack();
        }
    }

    private function importSeries(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('Series');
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
                if ($value !== null && trim((string) $value) !== '' && $value !== 'NULL') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $lineData['A'];
            $course = $lineData['B'];
            $schoolDays = (int) $lineData['C'];
            $workload = (int) $lineData['D'];
            $courseStep = (int) $lineData['E'];
            $completing = $lineData['F'] === 'TRUE' ? true : false;
            $mainEvaluationRule = strtolower($lineData['G']);
            $alternativeEvaluationRule = strtolower($lineData['H']);

            $boundCourse = \App\Models\LegacyCourse::where('nm_curso', $course)
            ->first(['cod_curso']);
            $boundMainEvaluationRule = \App\Models\LegacyEvaluationRule::where('nome', 'like', '%' . $mainEvaluationRule . '%')
            ->first();
            $boundAlternativeEvaluationRule = \App\Models\LegacyEvaluationRule::where('nome', 'like', '%' . $alternativeEvaluationRule . '%')
            ->first();

            if (!$boundCourse || !$boundMainEvaluationRule || !$boundAlternativeEvaluationRule) {
                continue;
            }

            $serieData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'ref_cod_curso' => $boundCourse->cod_curso,
                'nm_serie' => $name,
                'etapa_curso' => $courseStep,
                'concluinte' => $completing ? 1 : 0,
                'carga_horaria' => $workload,
                'data_cadastro' => now(),
                'ativo' => 1,
                'regra_avaliacao_id' => $boundMainEvaluationRule->getKey(),
                'regra_avaliacao_diferenciada_id' => $boundAlternativeEvaluationRule->getKey(),
                'dias_letivos' => $schoolDays,
                'alerta_faixa_etaria' => 1,
                'importar_serie_pre_matricula' => 1,
            ];

            DB::table('pmieducar.serie')->insert($serieData);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    private function importSchools(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('Escolas');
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
                if ($value !== null && trim((string) $value) !== '' && $value !== 'NULL') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $name = $this->removeDigits($lineData['A']) ?? null;
            $inepCode = $lineData['C'] ?? null;
            $acronym = $this->removeDigits($lineData['D']) ?? null;
            $courses = $lineData['E'] ?? null;
            $locationZone = $this->removeDigits($lineData['F']) ?? null;
            $workingSituation = $this->removeDigits($lineData['H']) ?? null;
            $managersString = $lineData['J'] ?? null;

            $legalEntity = \App\Models\LegacyOrganization::where('fantasia', strtoupper($name))->first(['idpes']);

            if (!$legalEntity) {
                $skippedCount++;
                continue;
            }

            $legalEntityAddress = DB::table('public.person_has_place')
            ->where('person_id', $legalEntity->idpes)->value('place_id');

            if (!$legalEntityAddress) {
                $skippedCount++;
                continue;
            }

            $placeAddress = DB::table('public.places')
            ->where('id', $legalEntityAddress)
            ->first();

            $mainManagerName = $managersString ? explode('|', $managersString)[0] : [];
            $manager = DB::table('cadastro.pessoa')->where('nome', strtoupper($mainManagerName))->value('idpes');

            $schoolData = [
                'ref_usuario_cad' => 1,
                'ref_usuario_exc' => 1,
                'ref_idpes' => $legalEntity->idpes,
                'ref_cod_instituicao'=> LegacyInstitution::first()->cod_instituicao,
                'sigla' => $acronym,
                'data_cadastro' => now(),
                'ativo' => 1,
                'latitude' => (string) $placeAddress->latitude,
                'longitude'=> (string) $placeAddress->longitude,
                'ref_idpes_gestor' => $manager,
                'zona_localizacao' => $locationZone === "URBANA" ? 1 : 2,
                'regulamentacao' => 1,
                'inep_escola_sede' => $inepCode,
                'situacao_funcionamento' => str_contains($workingSituation, 'FUNCIONAMENTO') ? 1 : 2,
                'dependencia_administrativa' => 3,
            ];

            $school = DB::table('pmieducar.escola')->insertGetId($schoolData, 'cod_escola');

            $explodedCoursesNames = explode('|', $courses);

            foreach ($explodedCoursesNames as $courseName) {
                $course = \App\Models\LegacyCourse::where('nm_curso', 'like', '%' . strtoupper($courseName) . '%')->first(['cod_curso']);
                if(!$course) {
                    continue;
                }
                $schoolCourseData = [
                    'ref_cod_escola' => $school,
                    'ref_cod_curso' => $course->getKey(),
                    'ref_usuario_cad' => 1,
                    'data_cadastro' => now(),
                    'ativo' => 1,
                    'anos_letivos' => '{2027}',
                ];
                DB::table('pmieducar.escola_curso')->insert($schoolCourseData);
            }

            $schoolAcademicYearData = [
                'ref_cod_escola' => $school,
                'ano' => 2027,
                'ref_usuario_cad' => 1,
                'ref_usuario_exc' => 1,
                'andamento' => 1,
                'copia_turmas' => 1,
                'copia_dados_professor' => 1,
                'created_at' => now()
            ];

            DB::table('pmieducar.escola_ano_letivo')->insert($schoolAcademicYearData);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    private function importLegalEntities(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('PessoasJuridicas');
        $activeSheet = $spreadsheet->getActiveSheet();
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        $citiesCache = [];

        foreach ($activeSheet->getRowIterator(2) as $row) {
            $cellIteratopr = $row->getCellIterator();
            $cellIteratopr->setIterateOnlyExistingCells(true);

            $lineData = [];
            foreach ($cellIteratopr as $cell) {
                $value = $cell->getValue();
                if ($value !== null && trim((string) $value) !== '' && $value !== 'NULL') {
                    $lineData[$cell->getColumn()] = $value;
                }
            }

            if (empty($lineData)) {
                $skippedCount++;
                continue;
            }

            $fantasyName = $this->removeDigits($lineData['A']) ?? null;
            $socialReason = $this->removeDigits($lineData['B']) ?? null;
            $cnpj = (int) preg_replace('/\D/', '', $lineData['C']) ?? null;
            $cep = preg_replace('/\D/', '', $lineData['D']) ?? null;
            $address = $this->removeDigits($lineData['E']) ?? null;
            $neighbourhood = $this->removeDigits($lineData['F']) ?? null;
            $number = (string) $lineData['G'] ?? null;
            $city = $this->removeDigits($lineData['H']) ?? null;
            $latitude = $lineData['I'] ?? null;
            $longitude = $lineData['J'] ?? null;

            $personData = [
                'nome' => strtoupper($socialReason),
                'slug' => strtoupper($socialReason),
                'tipo' => 'J',
                'situacao' => 'A',
                'origem_gravacao' => 'M',
                'operacao' => 'I',
            ];

            $person = DB::table('cadastro.pessoa')->insertGetId([
                ...$personData,
                'data_cad' => now(),
            ], 'idpes');

            $legalData = [
                'idpes' => $person,
                'cnpj' => $cnpj,
                'origem_gravacao' => 'M',
                'idpes_cad' => 1,
                'operacao' => 'I',
                'fantasia' => $fantasyName,
                'data_cad' => now(),
            ];
            
            DB::table('cadastro.juridica')->insert($legalData);
            
            if (!$address || !$cep) {
                continue;
            }

            $cityId = null;
            if ($city) {
                if(!array_key_exists($city, $citiesCache)) {
                    $citiesCache[$city] = DB::table('public.cities')
                    ->whereRaw('UPPER(name) = ?', [$city])
                    ->value('id');
                }
                $cityId = $citiesCache[$city];
            }
            $legalEntityAddressData = [
                'city_id' => $cityId,
                'address' => $address,
                'number' => $number,
                'neighborhood' => $neighbourhood,
                'postal_code' => $cep,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $place = DB::table('public.places')->insertGetId(
                $legalEntityAddressData
            );

            DB::table('public.person_has_place')->insert([
                'person_id' => $person,
                'place_id' => $place,
                'type' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    private function importEmployeeBinds(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('PessoasFisicas');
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

            $name = $this->removeDigits($lineData['A']) ?? null;
            $role = $this->removeDigits($lineData['D']) ?? null;

            $personObj = \App\Models\LegacyPerson::where('nome', strtoupper($name))->first(['idpes']);
            $roleObj = \App\Models\LegacyRole::where('nm_funcao', strtoupper($role))->first(['cod_funcao']);

            if (!$personObj || !$roleObj) {
                $skippedCount++;
                continue;
            }

            $employeeData = [
                'cod_servidor' => $personObj->idpes,
                'ref_cod_instituicao' => LegacyInstitution::first()->cod_instituicao,
                'carga_horaria' => 42,
                'data_cadastro' => now(),
                'ativo' => 1,
            ];

            if (\App\Models\Employee::where('cod_servidor', $employeeData['cod_servidor'])->exists()) {
                $skippedCount++;
                continue;
            }

            $employee = DB::table('pmieducar.servidor')->insertGetId($employeeData, 'cod_servidor');

            $employeeRoleData = [
                'ref_ref_cod_instituicao' => LegacyInstitution::first()->cod_instituicao,
                'ref_cod_servidor' => $employee,
                'ref_cod_funcao' => $roleObj->cod_funcao,
            ];

            DB::table('pmieducar.servidor_funcao')->insert($employeeRoleData);

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    private function importPhisicalPeople(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('PessoasFisicas');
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

            $name = $this->removeDigits($lineData['A']) ?? null;
            $birthDate = $lineData['C'] ?? null;

            $personData = [
                'nome' => strtoupper($name),
                'slug' => strtolower($name),
                'tipo' => 'F',
                'situacao' => 'A',
                'origem_gravacao' => 'M',
                'operacao' => 'I',
            ];

            if (\App\Models\LegacyPerson::where('nome', $personData['nome'])->exists()) {
                $skippedCount++;
                continue;
            }

            $person = DB::table('cadastro.pessoa')->insertGetId([
                ...$personData,
                'data_cad' => now(),
            ], 'idpes');

            $phisicalData = [
                'data_nasc' => $birthDate != null ? DateTime::createFromFormat('d/m/Y', $birthDate)?->format('Y-m-d') : '2000-01-01',
                'sexo' => 'M',
                'idpes' => $person,
                'pais_residencia' => 76,
                'localizacao_diferenciada' => 0,
                'ativo' => 1,
                'ref_usuario_exc' => 1,
                'zona_localizacao_censo' => 1,
                'origem_gravacao' => 'M',
                'operacao' => 'I',
            ];

             if (\App\Models\LegacyIndividual::where('idpes', $phisicalData['idpes'])->exists()) {
                $skippedCount++;
                continue;
            }

            DB::table('cadastro.fisica')->insertGetId([
                ...$phisicalData,
                'data_cad' => now(),
            ], 'idpes');

            $successCount++;
        }

        return [
            'success' => $successCount,
            'skipped' => $skippedCount,
            'error' => $errorCount,
        ];
    }

    private function importRoles(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('Funcoes');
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

            $name = $this->removeDigits($lineData['A']) ?? null;
            $isProfessor = $lineData['B'] ?? null;

            $roleData = [
                'ref_usuario_cad' => 1,
                'nm_funcao' => strtoupper($name),
                'abreviatura' => substr(strtoupper($name), 0, 3),
                'professor' => (int) $isProfessor,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
                'ativo' => 1,
            ];

            if (\App\Models\LegacyRole::where('nm_funcao', $roleData['nm_funcao'])->exists()) {
                $skippedCount++;
                continue;
            }

            DB::table('pmieducar.funcao')->insert([
                ...$roleData,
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

    private function importCourses(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('Cursos');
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

            $name = $this->removeDigits($lineData['A']) ?? null;
            $educationLevel = $this->removeDigits($lineData['B']) ?? null;
            $educationType = $this->removeDigits($lineData['C']) ?? null;
            $regimeType = $this->removeDigits($lineData['D']) ?? null;
            $acronym = $this->removeDigits($lineData['E']) ?? null;
            $stages = $lineData['F'] ?? null;
            $timeRemaining = $lineData['G'] ?? null;
            $workload = $lineData['H'] ?? null;
            $modality = $this->removeDigits($lineData['I']) ?? null;

            $boundRegime = \App\Models\LegacyRegimeType::where('nm_tipo', 'like', '%'.strtoupper($regimeType).'%')->first(['cod_tipo_regime']);
            $boundEducationLevel = \App\Models\LegacyEducationLevel::where('nm_nivel', strtoupper($educationLevel))->first(['cod_nivel_ensino']);
            $boundEducationType = \App\Models\LegacyEducationType::where('nm_tipo', strtoupper($educationType))->first(['cod_tipo_ensino']);

            $courseData = [
                'ref_usuario_cad' => 1,
                'ref_cod_tipo_regime' => $boundRegime->cod_tipo_regime,
                'ref_cod_nivel_ensino' => $boundEducationLevel->cod_nivel_ensino,
                'ref_cod_tipo_ensino' => $boundEducationType->cod_tipo_ensino,
                'nm_curso' => strtoupper($name),
                'sgl_curso' => strtoupper($acronym),
                'qtd_etapas' => (int) $stages,
                'carga_horaria' => (float) $workload,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
                'hora_falta' => (int) $timeRemaining,
                'ativo' => 1,
                'modalidade_curso' => strtoupper($modality) == "REGULAR" ? 1 : 0,
                'padrao_ano_escolar' => 1,
                'multi_seriado' => $boundRegime->tipo_regime == "SERIADO" ? 1 : 0,
            ];

            if (\App\Models\LegacyCourse::where('nm_curso', $courseData['nm_curso'])->exists()) {
                $skippedCount++;
                continue;
            }

            DB::table('pmieducar.curso')->insert([
                ...$courseData,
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

    private function importStages(Spreadsheet $spreadsheet)
    {
        $spreadsheet->setActiveSheetIndexByName('Etapas');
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

            $name = $this->removeDigits($lineData['A']) ?? null;
            $stagesNumber = $lineData['B'] ?? null;

            $stageData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => strtoupper($name),
                'num_etapas' => (int) $stagesNumber,
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
            ];

            if (\App\Models\LegacyStageType::where('nm_tipo', $stageData['nm_tipo'])->exists()) {
                $skippedCount++;
                continue;
            }

            DB::table('pmieducar.modulo')->insert([
                ...$stageData,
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

            $name = $this->removeDigits($lineData['A']) ?? null;

            $classTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => strtoupper($name),
                'sgl_tipo' => strtoupper($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
            ];

            if (\App\Models\LegacySchoolClassType::where('nm_tipo', $classTypeData['nm_tipo'])->exists()) {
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

            $name = $this->removeDigits($lineData['A']) ?? null;

            $regimeTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => strtoupper($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
            ];

            if (\App\Models\LegacyEducationType::where('nm_tipo', $regimeTypeData['nm_tipo'])->exists()) {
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

            $name = $this->removeDigits($lineData['A']) ?? null;

            $educationTypeData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_tipo' => strtoupper($name),
                'ativo' => 1,
                'atividade_complementar' => 0,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
            ];

            if (\App\Models\LegacyEducationType::where('nm_tipo', $educationTypeData['nm_tipo'])->exists()) {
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

            $name = $this->removeDigits($lineData['A']) ?? null;

            $educationLevelData = [
                'ref_usuario_exc' => 1,
                'ref_usuario_cad' => 1,
                'nm_nivel' => strtoupper($name),
                'ativo' => 1,
                'ref_cod_instituicao' => LegacyInstitution::first(['cod_instituicao'])->cod_instituicao,
            ];

            if (\App\Models\LegacyEducationLevel::where('nm_nivel', $educationLevelData['nm_nivel'])->exists()) {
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

    private function removeDigits(?string $text = null)
    {
        return preg_replace('/[\d_\t\r\n]+/u', '', $text ?? '');
    }
}
