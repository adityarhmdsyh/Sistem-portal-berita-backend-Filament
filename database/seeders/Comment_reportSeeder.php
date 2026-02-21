<?php

namespace Database\Seeders;

use App\Models\Comment_report;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Comment_reportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $reports = [
    [
        'user_id' => 1,
        'comment_id' => 1,
        'category' => 'Hate Speech',
        'reason' => 'Artikel ini sangat membantu, terima kasih!',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'user_id' => 2,
        'comment_id' => 1,
        'category' => 'Provokasi',
        'reason' => 'Konten ini menurut saya kurang akurat.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'user_id' => 1,
        'comment_id' => 2,
        'category' => 'Mengandung Iklan',
        'reason' => 'Komentarnya mengarah ke promosi tidak jelas.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'user_id' => 2,
        'comment_id' => 3,
        'category' => 'Bahasa Kasar',
        'reason' => 'Bahasanya kurang sopan untuk publik.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'user_id' => 1,
        'comment_id' => 4,
        'category' => 'Hoaks',
        'reason' => 'Informasi yang disampaikan tidak benar.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'user_id' => 2,
        'comment_id' => 5,
        'category' => 'Di Luar Topik',
        'reason' => 'Komentarnya tidak relevan dengan isi artikel.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
];


        foreach ($reports as $report) {
            Comment_report::create($report);
        }
    }
}
