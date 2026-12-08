<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeMasterSeeder extends Seeder
{
    public function run(): void
    {
        // Remove only the synthetic EMP-001...EMP-990 rows created by the old seeder.
        // Database cascades may remove related test attendance/spin rows for those placeholders.
        DB::table('master_attendance')
            ->where('company', 'Seatrium')
            ->whereIn('badge_id', function ($query) {
                $query->select('badge_id')
                    ->from('master_attendance')
                    ->where('company', 'Seatrium')
                    ->whereRaw("badge_id ~ '^EMP-[0-9]{3}$'");
            })
            ->delete();

        $participants = [
            [1063098, 'Dani Rizky Saputra', 'Structure', '0881082466479'],
            [10045504, 'Nurtia Putri Sari', 'HSE', '081386000462'],
            [10042679, 'Gilang Putra Pratama', 'Fitter 1', '085765687488'],
            [10062977, 'Amar Rahmaulana', 'HSE', '081266251598'],
            [10055751, 'Muhammad Ath Thoriq A', 'Piping', '085264336604'],
            [10049780, 'Wawan Hernawan', 'FITTER structure', '082171324353'],
            [30220, 'Sahwal Rizki Prastiantho', 'HSE INTERNSHIP', '0895410590616'],
            [1058179, 'Arya Pandu 6', 'Structure', '085664969116'],
            [10052229, 'Andry Andy Simarmata', 'Structure fitter', '081276351565'],
            [1064110, 'M Chairul Mufid', 'GRINDER', '081991038200'],
            [1048609, 'Sarjono Hadi', 'HSE', '085210000552'],
            [1054130, 'Evan Syaputra', 'WORKS', '0895366043332'],
            [10040219, 'Serlianah Situmeang', 'Finance', '081276372948'],
            [10042933, 'Agung Ridho Yutisio', 'IT', '082268599418'],
            [10033016, 'Yuhelmi N', 'Engineering', '081364597884'],
            [10057351, 'Pradilla Susanti', 'HSSE - Security', '082286268498'],
            [1056806, 'Fikry Syukur Sukmara', 'QA/QC', '081277653357'],
            [10056825, 'Veronica Chandra', 'Finance', '081370236839'],
            [9090297, 'Annisa Sukocowati', 'HSE', '08137118789'],
            [1055271, 'M. Alif Tidi Yudistira', 'PCMS', '081371463367'],
            [1053054, 'M. Ikramul Hamri', 'HSE', '082394700470'],
            [1056861, 'Riendra Mukramin', 'QA/QC', '089665442302'],
            [10054556, 'Fakhral Nisa', 'HRD', '081917476802'],
            [1055268, 'Khadri Syahputra', 'QA/QC', '082170791089'],
            [10059321, 'Ayu Wulandari', 'ENGINEERING', '082280230909'],
            [1056523, 'Indra Gunawan', 'Yard Development', '085267902452'],
            [1055239, 'Aditya Akhyar Zikri', 'PCMS DATA TECHNICIAN', '0895329399733'],
            [1064919, 'Akmal Ikhsanul Hamdi', 'Workpack Control', '087899385433'],
            [1053812, 'Fahria Mumthihani', 'Planning', '0895378814690'],
            [1054389, 'Muhammad Ramzy', 'QA/QC', '089512477526'],
            [10041835, 'Andrian Saputra', 'QA/QC', '081270985329'],
            [1044271, 'Suganda Putra Nasution', 'Warehouse', '082171485685'],
            [10031151, 'Eko Arisandi', 'warehouse', '081319253233'],
            [10058993, 'Dimas Anzasmara', 'Piping', '081906140596'],
            [1045468, 'Widia Aprilia', 'PMO', '08999455977'],
            [10031104, 'Wulandari', 'HSE', '085374417226'],
            [1055898, 'Abdul Tumonggo Lubis', 'ENGINEERING', '082387111981'],
            [1058105, 'Rieszky Putra Bahari', 'WAREHOUSE', '08139706393'],
            [10063183, 'Canra Kurniawan Hutabarat', 'Welder', '082276948691'],
            [1067714, 'Muhammad Rizqi Aprial', 'PMT NDE 2', '081268320292'],
            [10061993, 'Afriadi', 'Electrical', '081268581746'],
            [1065022, 'Krisna Surya Sianturi', 'PIPE FITTER', '082260684410'],
            [10031203, 'Marthin Silaen', 'Work & Shipwright', '082283006117'],
            [1067689, 'Husni Maray', 'Elektrikal', '081268334593'],
            [1056158, 'Zulkarnain Trysyahputra', 'Rigger', '082288215801'],
            [10062081, 'Joko Anggara', 'Lifting', '082288423643'],
            [1057293, 'Muh Rivanto', 'Plumber', '081277980545'],
            [10041822, 'Anhar Munir', 'Piping', '081372589786'],
            [10061936, 'Tri Wahyudi', 'EIT', '081266717966'],
            [1055158, 'Debora Santa Lucya Simanjuntak', 'Engineering', '0895629458064'],
            [1063596, 'Alexander', 'Grinder', '082282284041'],
            [1058217, 'David Jaya Ronaldoh Nababan', 'Structure', '081266683650'],
            [10037346, 'Is Selfi Murdiyantoro', 'Warehouse', '082386600030'],
            [10035761, 'Riza Nurjanah', 'HR', '089682330057'],
            [10042073, 'Joko Yuwono', 'HSE', '08127745631'],
            [10038632, 'Ahmad Nur Qozin', 'Work & Shipwright', '082301742928'],
            [1066839, 'Reyhan Awaliyah Faza', 'Structural', '08981317577'],
            [10059415, 'Farhan Ba’da Adha', 'Structure', '087775172433'],
            [1064846, 'M Fazil', 'welder structure', '085355085017'],
            [1063781, 'Abdi Sa', 'Petro Brash', '085184102472'],
            [1053024, 'Victor Rangga', 'HSSE', '08127222112'],
            [1053266, 'Tanaka Nanda Aswin', 'Engineering', '081266661145'],
            [1067460, 'Aliudin', 'Piping /welder', '081317611643'],
            [1067314, 'Daniel Zega', 'SMOE', '082170264099'],
            [1061703, 'Joel Putra Panggabean', 'Fitter structure', '085320852151'],
            [1060659, 'Sandy Yusuf Ananda', 'Piping', '082163617590'],
        ];

        foreach ($participants as [$badgeId, $name, $department, $whatsapp]) {
            DB::table('master_attendance')->updateOrInsert(
                ['badge_id' => (string) $badgeId],
                [
                    'name' => $name,
                    'department' => $department,
                    'total_points' => 30,
                    'whatsapp_number' => $whatsapp,
                    'position' => null,
                    'project' => null,
                    'company' => null,
                    'is_manager' => false,
                ]
            );
        }
    }
}
