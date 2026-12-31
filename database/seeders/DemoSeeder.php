<?php

namespace Database\Seeders;

use Database\Factories\LegacyCourseFactory;
use Database\Factories\LegacyKnowledgeAreaFactory;
use Database\Factories\LegacyPeriodFactory;
use Database\Factories\LegacySchoolFactory;
use Database\Factories\LegacyUserFactory;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        LegacyUserFactory::new()->current();

        $morning = LegacyPeriodFactory::new()->morning();
        $afternoon = LegacyPeriodFactory::new()->afternoon();
        $full = LegacyPeriodFactory::new()->full();

        $knowledgeAreaForEarlyChildhoodEducation = LegacyKnowledgeAreaFactory::new()->earlyChildhoodEducation();
        $knowledgeAreaForElementarySchool = LegacyKnowledgeAreaFactory::new()->elementarySchool();
    }
}
