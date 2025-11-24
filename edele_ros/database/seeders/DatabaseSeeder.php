<?php

namespace Database\Seeders;

use App\Models\announcements;
use App\Models\User;
use App\Models\Horse;
use App\Models\Lesson;
use Carbon\Carbon;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            //owner:
            [
                'role' => 'owner',
                'first_name' => 'Peter',
                'last_name' => 'Griffin',
                'email' => 'peter@griffin.com',
                'phone_number' => '1111111111',
                'password' => bcrypt('Welkom123!'),
            ],

            //instructors:
            [
                'role' => 'instructor',
                'first_name' => 'test',
                'last_name' => 'instructor1',
                'email' => 'test@instructor1.com',
                'phone_number' => '1212121212',
                'password' => bcrypt('Welkom123!'),
            ],
            [
                'role' => 'instructor',
                'first_name' => 'test',
                'last_name' => 'instructor2',
                'email' => 'test@instructor2.com',
                'phone_number' => '4242424242',
                'password' => bcrypt('Welkom123!'),
            ],
            [
                'role' => 'instructor',
                'first_name' => 'test',
                'last_name' => 'instructor3',
                'email' => 'test@instructor3.com',
                'phone_number' => '4646464646',
                'password' => bcrypt('Welkom123!'),
            ],
            [
                'role' => 'instructor',
                'first_name' => 'test',
                'last_name' => 'instructor4',
                'email' => 'test@instructor4.com',
                'phone_number' => '7647467647',
                'password' => bcrypt('Welkom123!'),
            ],
            // more instructors can be added here
            // [
            //     'role' => 'instructor',
            //     'first_name' => 'test',
            //     'last_name' => 'instructor<number>',
            //     'email' => 'test@instructor<numer>.com',
            //     'phone_number' => '0000000000',
            //     'password' => bcrypt('Welkom123!'),
            // ],

            //students:
            [
                'role' => 'student',
                'first_name' => 'test',
                'last_name' => 'student1',
                'email' => 'test@student1.com',
                'phone_number' => '5647456764',
                'password' => bcrypt('Welkom123!'),
            ],
            [
                'role' => 'student',
                'first_name' => 'test',
                'last_name' => 'student2',
                'email' => 'test@student2.com',
                'phone_number' => '2222222222',
                'password' => bcrypt('Welkom123!'),
            ],
            [
                'role' => 'student',
                'first_name' => 'test',
                'last_name' => 'student3',
                'email' => 'test@student3.com',
                'phone_number' => '3333333333',
                'password' => bcrypt('Welkom123!'),
            ],
            // more students can be added here
            // [
            //     'role' => 'student',
            //     'first_name' => 'test',
            //     'last_name' => 'student<number>',
            //     'email' => 'test@student<number>.com',
            //     'phone_number' => '0000000000',
            //     'password' => bcrypt('Welkom123!'),
            // ],
        ];

        foreach ($users as $userData) {
            User::factory()->create($userData);
        }

        $horses = [
            // Hengsten
            [
                'name' => 'Thunderbolt',
                'image' => 'images/horses/ThunderBolt_Horse.jpg',
                'description' => 'Een vurige hengst met een krachtige tred, moeilijk te beheersen maar indrukwekkend in de arena.',
                'gender' => 'hengst',
                'temperament' => 'wild',
                'age' => 7,
            ],
            [
                'name' => 'Midnight King',
                'image' => 'images/horses/MidnightKing_Horse.jpg',
                'description' => 'Een trotse zwarte hengst, meestal rustig maar met een sterke, heersende uitstraling.',
                'gender' => 'hengst',
                'temperament' => 'average',
                'age' => 12,
            ],
            // Ruinen
            [
                'name' => 'Ironhoof',
                'image' => 'images/horses/Ironhoof_Horse.jpg',
                'description' => 'Gebouwd als een tank, koppig en dapper, vaak een test voor het geduld van zijn ruiter.',
                'gender' => 'ruin',
                'temperament' => 'wild',
                'age' => 9,
            ],
            [
                'name' => 'Shadowmane',
                'image' => 'images/horses/Shadowmane_Horse.jpg',
                'description' => 'Stil en betrouwbaar, een trouwe metgezel die rustige ritten boven spanning verkiest.',
                'gender' => 'ruin',
                'temperament' => 'average',
                'age' => 14,
            ],
            [
                'name' => 'Stormbreaker',
                'image' => 'images/horses/Stormbreaker_Horse.jpg',
                'description' => 'Energiek en rusteloos, bekend om plotselinge snelheidsuitbarstingen en onvoorspelbare sprongen.',
                'gender' => 'ruin',
                'temperament' => 'wild',
                'age' => 6,
            ],
            [
                'name' => 'Braveheart',
                'image' => 'images/horses/Braveheart_Horse.jpg',
                'description' => 'Zachtaardig en loyaal, perfect voor beginners en altijd bereid om te pleasen.',
                'gender' => 'ruin',
                'temperament' => 'tame',
                'age' => 11,
            ],
            [
                'name' => 'Ghost Rider',
                'image' => 'images/horses/GhostRider_Horse.jpg',
                'description' => 'Mysterieus en snel, met een kalme geest maar een plotselinge vonk wanneer hij wordt uitgedaagd.',
                'gender' => 'ruin',
                'temperament' => 'average',
                'age' => 8,
            ],
            // Merries
            [
                'name' => 'Moonlight Grace',
                'image' => 'images/horses/MoonlightGrace_Horse.jpg',
                'description' => 'Elegant en soepel in haar bewegingen, met een lief temperament dat iedereen charmeert.',
                'gender' => 'merrie',
                'temperament' => 'tame',
                'age' => 10,
            ],
            [
                'name' => 'Golden Dawn',
                'image' => 'images/horses/GoldenDawn_Horse.jpg',
                'description' => 'Een stralende merrie met een gouden vacht, stabiel onder het zadel maar soms koppig.',
                'gender' => 'merrie',
                'temperament' => 'average',
                'age' => 13,
            ],
            [
                'name' => 'Whisperwind',
                'image' => 'images/horses/Whisperwind_Horse.jpg',
                'description' => 'Jong en vriendelijk, zacht van aard met een rustige draf, nog in training maar enthousiast.',
                'gender' => 'merrie',
                'temperament' => 'tame',
                'age' => 5,
            ],
            [
                'name' => 'Starlight Ember',
                'image' => 'images/horses/StarlightEmber_Horse.jpg',
                'description' => 'Een ervaren merrie, wijs en betrouwbaar, al geeft ze de voorkeur aan routine boven verandering.',
                'gender' => 'merrie',
                'temperament' => 'average',
                'age' => 15,
            ],
            [
                'name' => 'Silver Rose',
                'image' => 'images/horses/SilverRose_Horse.jpg',
                'description' => 'Gracieus en aanhankelijk, vaak te zien terwijl ze ruiters knuffelt en rustig is met kinderen.',
                'gender' => 'merrie',
                'temperament' => 'tame',
                'age' => 9,
            ],
            [
                'name' => 'Autumn Mist',
                'image' => 'images/horses/AutumnMist_Horse.jpg',
                'description' => 'Een jonge, vurige geest met eindeloze energie, moeilijk te hanteren maar vol belofte.',
                'gender' => 'merrie',
                'temperament' => 'wild',
                'age' => 4,
            ],
        ];

        foreach ($horses as $horseData) {
            Horse::create($horseData);
        }

        $announcements = [
            [
                'title' => 'Welkom bij Edele Ros',
                'content' => 'Wij heten iedereen van harte welkom op de vernieuwde en verbeterde website van Edele Ros. We hopen dat u hier nog vele jaren plezier van zult hebben. Veel succes met alle lessen die u in de toekomst volgt, en hopelijk ontmoeten we elkaar nog eens!',
                'created_at' => '2025/09/24 14:29:50',
                'updated_at' => '2025/09/24 14:29:50',
            ],
            [
                'title' => 'Roosterfunctie vernieuwd',
                'content' => 'De roosterfunctie is volledig vernieuwd en herwerkt. Alles werkt nu weer zoals het hoort, met een verbeterde gebruikservaring en overzichtelijkere planning. We hopen dat dit het plannen van uw lessen makkelijker maakt!',
                'created_at' => '2025/09/25 11:30:00',
                'updated_at' => '2025/09/25 11:30:00',
            ]
        ];

        foreach ($announcements as $announcementData) {
            announcements::create($announcementData);
        }

        $instructors = User::all()->where('role', 'instructor');

        // get current week's start and end
        $startOfWeek = Carbon::now()->startOfWeek(); // monday start
        $endOfWeek = Carbon::now()->endOfWeek();     // sunday end

        $lessons = [
            // monday lessons
            [
                'datetime' => $startOfWeek->copy()->setTime(10, 0),
                'duration' => 60,
                'lesson_goal' => 'Basisvaardigheden paardrijden leren',
            ],
            [
                'datetime' => $startOfWeek->copy()->setTime(14, 0),
                'duration' => 45,
                'lesson_goal' => 'Springoefeningen',
            ],
            // tuesday lessons
            [
                'datetime' => $startOfWeek->copy()->addDays(1)->setTime(11, 0),
                'duration' => 90,
                'lesson_goal' => 'Dressuurtraining',
            ],
            [
                'datetime' => $startOfWeek->copy()->addDays(1)->setTime(15, 30),
                'duration' => 60,
                'lesson_goal' => 'Therapeutisch rijden',
            ],
            // wednesday lessons
            [
                'datetime' => $startOfWeek->copy()->addDays(2)->setTime(9, 30),
                'duration' => 60,
                'lesson_goal' => 'Examentraining',
            ],
            [
                'datetime' => $startOfWeek->copy()->addDays(2)->setTime(13, 0),
                'duration' => 75,
                'lesson_goal' => 'Buitenrit',
            ],
            // thursday lesson
            [
                'datetime' => $startOfWeek->copy()->addDays(3)->setTime(10, 30),
                'duration' => 60,
                'lesson_goal' => 'Groepsles',
            ],
            // friday lesson
            [
                'datetime' => $startOfWeek->copy()->addDays(4)->setTime(14, 0),
                'duration' => 45,
                'lesson_goal' => 'Individuele les',
            ],
        ];

        foreach ($lessons as $lessonData) {
            $lesson = Lesson::create($lessonData);
            // Attach all instructors to the lesson
            $lesson->instructors()->attach($instructors->pluck('id')->toArray());
        }
    }
}
