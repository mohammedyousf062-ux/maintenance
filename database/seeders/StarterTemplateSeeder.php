<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StarterTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $list = [
            'home' => [['Test smoke detectors', 1, 'months'], ['Change air filter', 3, 'months'], ['Clean gutters', 6, 'months'], ['Check fire extinguisher', 1, 'months'], ['Service boiler', 12, 'months']],
            'car' => [['Car service', 12, 'months'], ['Change engine oil', 6, 'months'], ['Check tyre pressure', 2, 'weeks'], ['Rotate tyres', 6, 'months'], ['Check coolant level', 1, 'months']],
            'appliances' => [['Descale kettle', 3, 'months'], ['Clean washing machine', 1, 'months'], ['Clean dishwasher filter', 2, 'weeks'], ['Clean fridge coils', 6, 'months'], ['Clean AC filter', 1, 'months']],
            'garden' => [['Mow the lawn', 2, 'weeks'], ['Water plants', 3, 'days'], ['Prune bushes', 6, 'months'], ['Fertilise plants', 2, 'months']],
            'other' => [['Back up computer', 1, 'weeks']],
        ];
        foreach ($list as $category => $items) {
            foreach ($items as [$name, $value, $type]) {
                DB::table('starter_templates')->updateOrInsert(
                    ['name' => $name],
                    ['category' => $category, 'interval_value' => $value, 'interval_type' => $type]
                );
            }
        }
    }
}
