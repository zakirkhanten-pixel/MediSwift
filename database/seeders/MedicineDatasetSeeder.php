<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\PharmacyInventory;
use App\Models\Pharmacy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicineDatasetSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pain Relief', 'Antibiotics', 'Cold & Flu', 'Allergy', 'Diabetes',
            'Heart Medicines', 'Blood Pressure', 'Stomach & Acid', 'Vitamins & Supplements',
            'Skin Care', 'Eye Drops', 'Ear Medicines', 'Respiratory', 'Bone & Joint',
            'Hormones', 'Neurology', 'Mental Health', 'Kidney Care', 'Liver Care', 'General Health'
        ];

        $categoryIds = [];
        foreach ($categories as $catName) {
            $category = Category::updateOrCreate(
                ['name' => $catName],
                ['slug' => Str::slug($catName), 'status' => 'active']
            );
            $categoryIds[] = $category->id;
        }

        $manufacturers = [
            ['name' => 'GSK Pakistan', 'country' => 'Pakistan'],
            ['name' => 'Pfizer', 'country' => 'USA'],
            ['name' => 'Abbott Laboratories', 'country' => 'Pakistan'],
            ['name' => 'Sanofi Aventis', 'country' => 'France'],
            ['name' => 'Getz Pharma', 'country' => 'Pakistan'],
            ['name' => 'Martin Dow', 'country' => 'Pakistan'],
            ['name' => 'Hilton Pharma', 'country' => 'Pakistan'],
            ['name' => 'PharmEvo', 'country' => 'Pakistan'],
            ['name' => 'Searle Pakistan', 'country' => 'Pakistan'],
            ['name' => 'Novartis', 'country' => 'Switzerland'],
        ];

        $mfrIds = [];
        foreach ($manufacturers as $m) {
            $mfr = Manufacturer::updateOrCreate(['name' => $m['name']], ['country' => $m['country'], 'status' => 'active']);
            $mfrIds[] = $mfr->id;
        }

        // 50 real Pakistani medicines with actual data
        $realMeds = [
            ['name'=>'Panadol','generic'=>'Paracetamol','cat'=>0,'price'=>50,'form'=>'tablet','strength'=>'500mg'],
            ['name'=>'Panadol Extra','generic'=>'Paracetamol + Caffeine','cat'=>0,'price'=>80,'form'=>'tablet','strength'=>'500mg'],
            ['name'=>'Brufen','generic'=>'Ibuprofen','cat'=>0,'price'=>90,'form'=>'tablet','strength'=>'400mg'],
            ['name'=>'Ponstan','generic'=>'Mefenamic Acid','cat'=>0,'price'=>120,'form'=>'capsule','strength'=>'250mg'],
            ['name'=>'Disprin','generic'=>'Aspirin','cat'=>0,'price'=>40,'form'=>'tablet','strength'=>'300mg'],
            ['name'=>'Calpol','generic'=>'Paracetamol','cat'=>0,'price'=>70,'form'=>'syrup','strength'=>'120mg/5ml'],
            ['name'=>'Voltaren','generic'=>'Diclofenac','cat'=>0,'price'=>150,'form'=>'tablet','strength'=>'50mg'],
            ['name'=>'Tramal','generic'=>'Tramadol','cat'=>0,'price'=>200,'form'=>'capsule','strength'=>'50mg','rx'=>true],
            ['name'=>'Augmentin','generic'=>'Amoxicillin+Clavulanate','cat'=>1,'price'=>450,'form'=>'tablet','strength'=>'625mg','rx'=>true],
            ['name'=>'Amoxil','generic'=>'Amoxicillin','cat'=>1,'price'=>220,'form'=>'capsule','strength'=>'500mg','rx'=>true],
            ['name'=>'Ciproxin','generic'=>'Ciprofloxacin','cat'=>1,'price'=>300,'form'=>'tablet','strength'=>'500mg','rx'=>true],
            ['name'=>'Flagyl','generic'=>'Metronidazole','cat'=>1,'price'=>150,'form'=>'tablet','strength'=>'400mg'],
            ['name'=>'Keflex','generic'=>'Cephalexin','cat'=>1,'price'=>280,'form'=>'capsule','strength'=>'500mg','rx'=>true],
            ['name'=>'Azithral','generic'=>'Azithromycin','cat'=>1,'price'=>350,'form'=>'tablet','strength'=>'500mg','rx'=>true],
            ['name'=>'Rulid','generic'=>'Roxithromycin','cat'=>1,'price'=>320,'form'=>'tablet','strength'=>'150mg','rx'=>true],
            ['name'=>'Arinac','generic'=>'Ibuprofen+Pseudoephedrine','cat'=>2,'price'=>130,'form'=>'tablet','strength'=>'200mg'],
            ['name'=>'Actifed','generic'=>'Triprolidine+Pseudoephedrine','cat'=>2,'price'=>160,'form'=>'syrup','strength'=>'60ml'],
            ['name'=>'Decolgen','generic'=>'Phenylephrine+Paracetamol','cat'=>2,'price'=>120,'form'=>'tablet','strength'=>'Standard'],
            ['name'=>'Fludrex','generic'=>'Paracetamol+Caffeine','cat'=>2,'price'=>110,'form'=>'tablet','strength'=>'500mg'],
            ['name'=>'Corex-D','generic'=>'Dextromethorphan+CPM','cat'=>2,'price'=>180,'form'=>'syrup','strength'=>'100ml'],
            ['name'=>'Rigix','generic'=>'Cetirizine','cat'=>3,'price'=>120,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Zyrtec','generic'=>'Cetirizine','cat'=>3,'price'=>150,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Telfast','generic'=>'Fexofenadine','cat'=>3,'price'=>200,'form'=>'tablet','strength'=>'120mg'],
            ['name'=>'Clarityn','generic'=>'Loratadine','cat'=>3,'price'=>210,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Montair','generic'=>'Montelukast','cat'=>3,'price'=>250,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Glucophage','generic'=>'Metformin','cat'=>4,'price'=>300,'form'=>'tablet','strength'=>'500mg','rx'=>true],
            ['name'=>'Amaryl','generic'=>'Glimepiride','cat'=>4,'price'=>350,'form'=>'tablet','strength'=>'2mg','rx'=>true],
            ['name'=>'Galvus','generic'=>'Vildagliptin','cat'=>4,'price'=>600,'form'=>'tablet','strength'=>'50mg','rx'=>true],
            ['name'=>'Januvia','generic'=>'Sitagliptin','cat'=>4,'price'=>900,'form'=>'tablet','strength'=>'100mg','rx'=>true],
            ['name'=>'Diamicron','generic'=>'Gliclazide','cat'=>4,'price'=>400,'form'=>'tablet','strength'=>'80mg','rx'=>true],
            ['name'=>'Lopressor','generic'=>'Metoprolol','cat'=>5,'price'=>180,'form'=>'tablet','strength'=>'50mg','rx'=>true],
            ['name'=>'Concor','generic'=>'Bisoprolol','cat'=>5,'price'=>300,'form'=>'tablet','strength'=>'5mg','rx'=>true],
            ['name'=>'Aspirin Cardio','generic'=>'Aspirin','cat'=>5,'price'=>120,'form'=>'tablet','strength'=>'75mg'],
            ['name'=>'Plavix','generic'=>'Clopidogrel','cat'=>5,'price'=>500,'form'=>'tablet','strength'=>'75mg','rx'=>true],
            ['name'=>'Amlor','generic'=>'Amlodipine','cat'=>6,'price'=>200,'form'=>'tablet','strength'=>'5mg','rx'=>true],
            ['name'=>'Cozaar','generic'=>'Losartan','cat'=>6,'price'=>350,'form'=>'tablet','strength'=>'50mg','rx'=>true],
            ['name'=>'Omeprazole','generic'=>'Omeprazole','cat'=>7,'price'=>100,'form'=>'capsule','strength'=>'20mg'],
            ['name'=>'Nexium','generic'=>'Esomeprazole','cat'=>7,'price'=>300,'form'=>'tablet','strength'=>'40mg'],
            ['name'=>'Motilium','generic'=>'Domperidone','cat'=>7,'price'=>120,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Buscopan','generic'=>'Hyoscine','cat'=>7,'price'=>150,'form'=>'tablet','strength'=>'10mg'],
            ['name'=>'Centrum','generic'=>'Multivitamin','cat'=>8,'price'=>800,'form'=>'tablet','strength'=>'Standard'],
            ['name'=>'Caltrate','generic'=>'Calcium+Vitamin D','cat'=>8,'price'=>400,'form'=>'tablet','strength'=>'600mg'],
            ['name'=>'Neurobion','generic'=>'Vitamin B Complex','cat'=>8,'price'=>250,'form'=>'tablet','strength'=>'Standard'],
            ['name'=>'Dermovate','generic'=>'Clobetasol','cat'=>9,'price'=>350,'form'=>'cream','strength'=>'0.05%','rx'=>true],
            ['name'=>'Betnovate','generic'=>'Betamethasone','cat'=>9,'price'=>200,'form'=>'cream','strength'=>'0.1%'],
            ['name'=>'Visine','generic'=>'Tetrahydrozoline','cat'=>10,'price'=>180,'form'=>'drops','strength'=>'0.05%'],
            ['name'=>'Ventolin','generic'=>'Salbutamol','cat'=>12,'price'=>250,'form'=>'syrup','strength'=>'2mg/5ml'],
            ['name'=>'Seretide','generic'=>'Fluticasone+Salmeterol','cat'=>12,'price'=>1200,'form'=>'drops','strength'=>'250mcg','rx'=>true],
            ['name'=>'Xanax','generic'=>'Alprazolam','cat'=>16,'price'=>150,'form'=>'tablet','strength'=>'0.5mg','rx'=>true],
            ['name'=>'Lexotanil','generic'=>'Bromazepam','cat'=>16,'price'=>120,'form'=>'tablet','strength'=>'3mg','rx'=>true],
        ];

        // Stock medicine images by dosage form
        $formImages = [
            'tablet' => [
                'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=600&h=600&fit=crop',
            ],
            'capsule' => [
                'https://images.unsplash.com/photo-1559757175-7cb057fba93c?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1628771065518-0d82f1938462?w=600&h=600&fit=crop',
            ],
            'syrup' => [
                'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=600&h=600&fit=crop',
            ],
            'cream' => [
                'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=600&h=600&fit=crop',
            ],
            'drops' => [
                'https://images.unsplash.com/photo-1583947215259-38e31be8751f?w=600&h=600&fit=crop',
            ],
            'injection' => [
                'https://images.unsplash.com/photo-1632053002928-1919605ee6f7?w=600&h=600&fit=crop',
            ],
        ];

        foreach ($realMeds as $idx => $m) {
            $imgs = $formImages[$m['form']] ?? $formImages['tablet'];
            Medicine::updateOrCreate(
                ['sku' => 'MED-' . strtoupper(Str::slug($m['name']))],
                [
                    'name' => $m['name'],
                    'generic_name' => $m['generic'],
                    'category_id' => $categoryIds[$m['cat']],
                    'manufacturer_id' => $mfrIds[$idx % count($mfrIds)],
                    'dosage_form' => $m['form'],
                    'strength' => $m['strength'],
                    'pack_size' => '10s',
                    'status' => 'active',
                    'requires_prescription' => $m['rx'] ?? false,
                    'image' => $imgs[$idx % count($imgs)],
                ]
            );
        }

        // Generate more medicines across all categories to reach 500
        $genericNames = [
            'Paracetamol','Ibuprofen','Amoxicillin','Cetirizine','Metformin','Omeprazole',
            'Losartan','Amlodipine','Atorvastatin','Metoprolol','Diclofenac','Ranitidine',
            'Ciprofloxacin','Azithromycin','Doxycycline','Fluconazole','Pantoprazole',
            'Esomeprazole','Montelukast','Salbutamol','Prednisolone','Dexamethasone',
            'Levothyroxine','Lisinopril','Enalapril','Captopril','Furosemide','Spironolactone',
            'Gabapentin','Pregabalin','Sertraline','Fluoxetine','Escitalopram','Risperidone',
            'Olanzapine','Carbamazepine','Valproic Acid','Phenytoin','Warfarin','Enoxaparin',
        ];

        $brandPrefixes = ['Nova','Medi','Pharma','Bio','Vita','Sana','Cura','Hexa','Acti','Reno',
            'Myo','Dex','Flo','Oxy','Neo','Pro','Ultra','Max','Zen','Forte'];
        $brandSuffixes = ['ol','in','ex','an','on','il','al','en','ar','id',
            'ix','um','ate','ine','one','ide','ase','rin','din','zol'];

        $forms = ['tablet','capsule','syrup','injection','cream','drops'];

        for ($i = 51; $i <= 500; $i++) {
            $prefix = $brandPrefixes[array_rand($brandPrefixes)];
            $suffix = $brandSuffixes[array_rand($brandSuffixes)];
            $name = $prefix . $suffix . ' ' . rand(1, 9) * 50;
            $generic = $genericNames[array_rand($genericNames)];
            $catIdx = $i % 20;
            $form = $forms[array_rand($forms)];
            $price = rand(30, 2500);

            Medicine::updateOrCreate(
                ['sku' => 'MED-' . $i],
                [
                    'name' => $name,
                    'generic_name' => $generic,
                    'category_id' => $categoryIds[$catIdx],
                    'manufacturer_id' => $mfrIds[$i % count($mfrIds)],
                    'dosage_form' => $form,
                    'strength' => rand(5, 500) . 'mg',
                    'pack_size' => rand(1, 3) * 10 . 's',
                    'status' => 'active',
                    'requires_prescription' => rand(0, 4) === 0,
                    'image' => $formImages[$form][array_rand($formImages[$form])],
                ]
            );
        }

        // Create inventory for ALL medicines in the seeded pharmacy
        $pharmacy = Pharmacy::first();
        if ($pharmacy) {
            $allMeds = Medicine::all();
            foreach ($allMeds as $med) {
                PharmacyInventory::updateOrCreate(
                    ['pharmacy_id' => $pharmacy->id, 'medicine_id' => $med->id, 'batch_number' => 'BATCH-' . $med->id],
                    [
                        'price' => $this->getMedicinePrice($med->name),
                        'stock_quantity' => rand(20, 500),
                        'reorder_level' => 10,
                        'expiry_date' => now()->addMonths(rand(6, 24))->format('Y-m-d'),
                        'availability_status' => 'in_stock',
                        'last_restocked_at' => now(),
                    ]
                );
            }
        }
    }

    private function getMedicinePrice($name): float
    {
        // Return real price for known medicines
        $prices = [
            'Panadol' => 50, 'Panadol Extra' => 80, 'Brufen' => 90, 'Ponstan' => 120,
            'Disprin' => 40, 'Calpol' => 70, 'Voltaren' => 150, 'Augmentin' => 450,
            'Amoxil' => 220, 'Ciproxin' => 300, 'Flagyl' => 150, 'Arinac' => 130,
            'Rigix' => 120, 'Zyrtec' => 150, 'Glucophage' => 300, 'Centrum' => 800,
            'Ventolin' => 250, 'Nexium' => 300, 'Omeprazole' => 100, 'Motilium' => 120,
        ];
        return $prices[$name] ?? rand(50, 1500);
    }
}
