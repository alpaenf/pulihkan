<?php

namespace Database\Seeders;

use App\Models\Affirmation;
use Illuminate\Database\Seeder;

class AffirmationSeeder extends Seeder
{
    public function run(): void
    {
        $affirmations = [
            [
                'content' => 'Kamu sudah melakukan yang terbaik hari ini, dan itu sudah cukup.',
                'category' => 'self-compassion',
            ],
            [
                'content' => 'Tidak apa-apa untuk merasa lelah. Istirahat adalah bagian dari proses, bukan tanda kelemahan.',
                'category' => 'rest',
            ],
            [
                'content' => 'Setiap langkah kecil adalah kemajuan. Kamu bergerak maju dengan kecepatanmu sendiri.',
                'category' => 'progress',
            ],
            [
                'content' => 'Kesehatan mentalmu lebih penting daripada nilai sempurna.',
                'category' => 'priority',
            ],
            [
                'content' => 'Kamu lebih kuat dari yang kamu kira. Kamu sudah melewati 100% dari hari-hari terberatmu sejauh ini.',
                'category' => 'strength',
            ],
            [
                'content' => 'Tidak apa untuk meminta bantuan. Itu adalah tanda keberanian, bukan kelemahan.',
                'category' => 'support',
            ],
            [
                'content' => 'Perjalananmu unik. Jangan bandingkan dirimu dengan orang lain.',
                'category' => 'self-acceptance',
            ],
            [
                'content' => 'Kamu berhak untuk bahagia dan sehat, apapun pencapaianmu.',
                'category' => 'self-worth',
            ],
            [
                'content' => 'Hari ini mungkin berat, tapi kamu tidak sendirian dalam merasakannya.',
                'category' => 'solidarity',
            ],
            [
                'content' => 'Bernapas. Satu langkah dalam satu waktu. Kamu bisa melakukan ini.',
                'category' => 'mindfulness',
            ],
            [
                'content' => 'Kesalahanmu tidak mendefinisikan siapa kamu. Kamu selalu punya kesempatan untuk tumbuh.',
                'category' => 'growth',
            ],
            [
                'content' => 'Merawat diri sendiri bukan egois. Itu adalah investasi untuk masa depanmu.',
                'category' => 'self-care',
            ],
            [
                'content' => 'Kamu tidak perlu produktif setiap saat. Istirahat adalah produktivitas untuk jiwa.',
                'author' => 'Unknown',
                'category' => 'rest',
            ],
            [
                'content' => 'Perasaanmu valid. Kamu boleh merasa seperti ini.',
                'category' => 'validation',
            ],
            [
                'content' => 'Esok adalah hari baru dengan kesempatan baru. Hari ini sudah cukup.',
                'category' => 'hope',
            ],
        ];

        foreach ($affirmations as $aff) {
            Affirmation::create($aff);
        }
    }
}
