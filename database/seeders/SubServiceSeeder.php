<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Support\Str;

class SubServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['cyber-security', 'Penetration Testing', 'We test your systems like an attacker would and report the weak points.'],
            ['cyber-security', 'Cloud Security', 'We review your cloud setup and help you keep your data safe.'],
            ['risk-compliance', 'Compliance Audit', 'We check your processes against the rules that apply to your business.'],
            ['risk-compliance', 'Risk Assessment', 'We find business risks early and help you plan for them.'],
            ['forensic-investigation', 'Digital Forensics', 'We collect and study digital evidence in a careful way.'],
            ['forensic-investigation', 'Fraud Investigation', 'We look into suspected fraud and share clear findings.'],
            ['training-development', 'Security Awareness Training', 'We teach your staff how to spot common online threats.'],
            ['global-advisory', 'Market Entry Support', 'We help you plan your entry into a new country.'],
        ];

        foreach ($items as $item) {
            $service = Service::where('slug', $item[0])->first();

            if ($service) {
                $service->subServices()->create([
                    'title' => $item[1],
                    'slug' => Str::slug($item[1]),
                    'description' => $item[2],
                ]);
            }
        }
    }
}
