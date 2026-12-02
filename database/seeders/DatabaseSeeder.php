<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Reaction;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wisataku.test'],
            ['name' => 'Admin WisataKu', 'password' => 'password123', 'role' => 'admin']
        );

        $users = collect([
            ['Rina', 'rina@wisataku.test'],
            ['Dimas', 'dimas@wisataku.test'],
            ['Salsa', 'salsa@wisataku.test'],
        ])->map(fn ($u) => User::updateOrCreate(
            ['email' => $u[1]],
            ['name' => $u[0], 'password' => 'password123', 'role' => 'user']
        ));

        if (Destination::count() > 0) {
            return;
        }

        $destinations = [
            [
                'name' => 'Coban Siuk',
                'address' => 'Kab. Malang',
                'ticket_price' => 15000,
                'trek_length' => 1.5,
                'description' => "Air terjun dengan suasana hijau dan sejuk, cocok untuk wisata santai bersama keluarga.\n\nJalur menuju air terjun cukup landai. Gunakan alas kaki yang tidak licin dan datang pagi supaya lebih sepi.",
            ],
            [
                'name' => 'Coban Rondo',
                'address' => 'Pujon, Kab. Malang',
                'ticket_price' => 40000,
                'trek_length' => 1,
                'description' => "Air terjun populer di kawasan pegunungan Pujon dengan area wisata yang tertata.\n\nTersedia area parkir, warung makan, dan jalur jalan kaki yang mudah untuk semua umur.",
            ],
            [
                'name' => 'Coban Jidor',
                'address' => 'Kab. Malang',
                'ticket_price' => 10000,
                'trek_length' => 2,
                'description' => "Air terjun tersembunyi dengan jalur setapak melewati kebun dan sungai kecil.\n\nBawa jas hujan karena percikan air cukup deras, terutama saat musim hujan.",
            ],
            [
                'name' => 'Pantai Balekambang',
                'address' => 'Bantur, Kab. Malang',
                'ticket_price' => 15000,
                'trek_length' => null,
                'description' => "Pantai dengan pulau karang kecil yang bisa dicapai lewat jembatan.\n\nCocok untuk menikmati sore hari, tersedia warung dan area parkir luas.",
            ],
            [
                'name' => 'Gunung Bromo',
                'address' => 'Probolinggo, Jawa Timur',
                'ticket_price' => 54000,
                'trek_length' => 3.5,
                'description' => "Lautan pasir dengan kawah aktif yang terkenal dengan pemandangan matahari terbit.\n\nBawa jaket tebal karena suhu pagi hari bisa sangat dingin.",
            ],
            [
                'name' => 'Candi Borobudur',
                'address' => 'Magelang, Jawa Tengah',
                'ticket_price' => 50000,
                'trek_length' => null,
                'description' => "Candi Buddha besar yang dibangun pada abad ke-9 dengan relief yang panjang.\n\nSebaiknya pesan tiket lebih awal karena jumlah pengunjung dibatasi.",
            ],
        ];

        foreach ($destinations as $data) {
            $destination = Destination::create($data);

            foreach ($users as $user) {
                Reaction::create([
                    'user_id' => $user->id,
                    'destination_id' => $destination->id,
                    'type' => mt_rand(1, 5) > 1 ? 'like' : 'dislike',
                ]);
            }

            Review::create([
                'user_id' => $users->random()->id,
                'destination_id' => $destination->id,
                'body' => 'Tempatnya bagus dan worth it untuk dikunjungi, pastikan datang pagi supaya tidak terlalu ramai.',
            ]);
        }
    }
}
