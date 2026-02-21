<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class commentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $comments = [
            // ===== Komentar Utama =====
            [
                'user_id' => 1,
                'post_id' => 1,
                'parent_id' => null,
                'content' => 'Artikel ini sangat membantu, terima kasih!',
            ],
            [
                'user_id' => 2,
                'post_id' => 1,
                'parent_id' => null,
                'content' => 'Apakah ada update terbaru mengenai topik ini?',
            ],

            // ===== Balasan =====
            [
                'user_id' => 1,
                'post_id' => 1,
                'parent_id' => 1, // balasan komentar pertama
                'content' => 'Sama-sama! Nanti akan saya update kalau ada informasi baru.',
            ],
            [
                'user_id' => 2,
                'post_id' => 1,
                'parent_id' => 1, // balasan ke komentar pertama juga
                'content' => 'Saya juga menunggu update berikutnya.',
            ],
            [
                'user_id' => 1,
                'post_id' => 1,
                'parent_id' => 2, // balasan komentar kedua
                'content' => 'Untuk saat ini belum ada update tambahan bro.',
            ],
        ];

        foreach ($comments as $comment) {
            Comment::create($comment);
        }
    }
    }

