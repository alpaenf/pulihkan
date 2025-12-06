<?php

namespace Database\Seeders;

use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class RecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $recommendations = [
            // Low burnout (0-30)
            [
                'title' => 'Pertahankan Keseimbangan',
                'content' => 'Kondisimu saat ini baik! Terus jaga pola tidur dan istirahat teratur. Luangkan waktu untuk hobi yang kamu sukai.',
                'category' => 'rest',
                'min_burnout_score' => 0,
                'max_burnout_score' => 30,
                'icon' => 'star',
                'priority' => 10,
            ],
            [
                'title' => 'Jalan Pagi atau Sore',
                'content' => 'Manfaatkan energi positifmu dengan berjalan santai 20-30 menit. Udara segar akan menyegarkan pikiran.',
                'category' => 'movement',
                'min_burnout_score' => 0,
                'max_burnout_score' => 30,
                'icon' => 'walking',
                'priority' => 8,
            ],

            // Moderate burnout (31-50)
            [
                'title' => 'Teknik Pernapasan 4-7-8',
                'content' => 'Tarik napas 4 hitungan, tahan 7 hitungan, buang 8 hitungan. Ulangi 4 kali untuk menenangkan pikiran.',
                'category' => 'breathing',
                'min_burnout_score' => 31,
                'max_burnout_score' => 50,
                'icon' => 'wind',
                'priority' => 9,
            ],
            [
                'title' => 'Batasi Screen Time',
                'content' => 'Kurangi penggunaan gadget 1-2 jam sebelum tidur. Ganti dengan membaca buku atau mendengarkan musik tenang.',
                'category' => 'rest',
                'min_burnout_score' => 31,
                'max_burnout_score' => 50,
                'icon' => 'moon',
                'priority' => 8,
            ],
            [
                'title' => 'Ngobrol dengan Teman',
                'content' => 'Hubungi teman atau keluarga untuk berbagi cerita. Koneksi sosial membantu menurunkan stress.',
                'category' => 'social',
                'min_burnout_score' => 31,
                'max_burnout_score' => 50,
                'icon' => 'users',
                'priority' => 7,
            ],

            // High burnout (51-70)
            [
                'title' => 'Prioritaskan Istirahat',
                'content' => 'Kondisimu membutuhkan istirahat lebih. Tidur minimal 7-8 jam dan pertimbangkan untuk menunda tugas non-urgent.',
                'category' => 'rest',
                'min_burnout_score' => 51,
                'max_burnout_score' => 70,
                'icon' => 'bed',
                'priority' => 10,
            ],
            [
                'title' => 'Meditasi Guided 10 Menit',
                'content' => 'Coba aplikasi meditasi seperti Headspace atau Calm. Mulai dengan sesi 10 menit untuk menenangkan pikiran.',
                'category' => 'breathing',
                'min_burnout_score' => 51,
                'max_burnout_score' => 70,
                'icon' => 'lotus',
                'priority' => 9,
            ],
            [
                'title' => 'Break dari Akademik',
                'content' => 'Ambil jeda 1-2 hari dari tugas akademik jika memungkinkan. Komunikasikan kondisimu pada dosen pembimbing.',
                'category' => 'academic',
                'min_burnout_score' => 51,
                'max_burnout_score' => 70,
                'icon' => 'pause',
                'priority' => 8,
            ],

            // Critical burnout (71-100)
            [
                'title' => 'Konsultasi Profesional',
                'content' => 'Kondisimu perlu perhatian serius. Hubungi psikolog atau konselor kampus untuk mendapat dukungan profesional.',
                'category' => 'academic',
                'min_burnout_score' => 71,
                'max_burnout_score' => 100,
                'icon' => 'heart-pulse',
                'priority' => 10,
            ],
            [
                'title' => 'Istirahat Total',
                'content' => 'Prioritaskan kesehatan mentalmu. Pertimbangkan cuti akademik sementara atau kurangi beban SKS semester depan.',
                'category' => 'rest',
                'min_burnout_score' => 71,
                'max_burnout_score' => 100,
                'icon' => 'shield',
                'priority' => 9,
            ],
            [
                'title' => 'Dukungan Keluarga',
                'content' => 'Bicarakan kondisimu pada keluarga atau orang terdekat. Kamu tidak sendirian dalam menghadapi ini.',
                'category' => 'social',
                'min_burnout_score' => 71,
                'max_burnout_score' => 100,
                'icon' => 'home',
                'priority' => 8,
            ],
        ];

        foreach ($recommendations as $rec) {
            Recommendation::create($rec);
        }
    }
}
