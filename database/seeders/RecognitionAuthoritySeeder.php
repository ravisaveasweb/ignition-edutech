<?php

namespace Database\Seeders;

use App\Models\RecognitionAuthority;
use Illuminate\Database\Seeder;

class RecognitionAuthoritySeeder extends Seeder
{
    public function run(): void
    {
        $authorities = [
            [
                'name' => 'University Grants Commission',
                'slug' => 'ugc',
                'short_name' => 'UGC',
                'description' => 'Regulates and coordinates university education in India.',
                'website' => 'https://www.ugc.gov.in/',
                'sort_order' => 1,
            ],
            [
                'name' => 'National Assessment and Accreditation Council',
                'slug' => 'naac',
                'short_name' => 'NAAC',
                'description' => 'Assesses and accredits higher education institutions.',
                'website' => 'https://www.naac.gov.in/',
                'sort_order' => 2,
            ],
            [
                'name' => 'All India Council for Technical Education',
                'slug' => 'aicte',
                'short_name' => 'AICTE',
                'description' => 'Oversees technical education and applicable approvals in India.',
                'website' => 'https://www.aicte-india.org/',
                'sort_order' => 3,
            ],
            [
                'name' => 'Distance Education Bureau',
                'slug' => 'deb',
                'short_name' => 'UGC-DEB',
                'description' => 'Oversees recognition of eligible open and distance learning programmes.',
                'website' => 'https://deb.ugc.ac.in/',
                'sort_order' => 4,
            ],
            [
                'name' => 'National Board of Accreditation',
                'slug' => 'nba',
                'short_name' => 'NBA',
                'description' => 'Accredits eligible technical and professional programmes.',
                'website' => 'https://www.nbaind.org/',
                'sort_order' => 5,
            ],
            [
                'name' => 'National Medical Commission',
                'slug' => 'nmc',
                'short_name' => 'NMC',
                'description' => 'Regulates medical education and professional standards.',
                'website' => 'https://www.nmc.org.in/',
                'sort_order' => 6,
            ],
            [
                'name' => 'Bar Council of India',
                'slug' => 'bci',
                'short_name' => 'BCI',
                'description' => 'Regulates legal education and the legal profession in India.',
                'website' => 'https://www.barcouncilofindia.org/',
                'sort_order' => 7,
            ],
            [
                'name' => 'National Council for Teacher Education',
                'slug' => 'ncte',
                'short_name' => 'NCTE',
                'description' => 'Regulates teacher education programmes and institutions.',
                'website' => 'https://ncte.gov.in/',
                'sort_order' => 8,
            ],
            [
                'name' => 'Pharmacy Council of India',
                'slug' => 'pci',
                'short_name' => 'PCI',
                'description' => 'Regulates pharmacy education and professional standards.',
                'website' => 'https://www.pci.nic.in/',
                'sort_order' => 9,
            ],
            [
                'name' => 'Indian Nursing Council',
                'slug' => 'inc',
                'short_name' => 'INC',
                'description' => 'Coordinates and regulates nursing education standards.',
                'website' => 'https://indiannursingcouncil.org/',
                'sort_order' => 10,
            ],

            [
                'name' => 'Association of Indian Universities',
                'slug' => 'aiu',
                'short_name' => 'AIU',
                'description' => 'An association of Indian universities.',
                'website' => 'https://www.aiu.ac.in/',
                'sort_order' => 11,
            ],
        ];

        foreach ($authorities as $authority) {
            RecognitionAuthority::updateOrCreate(
                ['slug' => $authority['slug']],
                array_merge($authority, ['status' => true])
            );
        }
    }
}
