<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IncidentFactory extends Factory
{
    public function definition(): array
    {
        // Koordinat random sekitar Semarang
        $lat = $this->faker->latitude(-7.1, -6.8);
        $lng = $this->faker->longitude(110.3, 110.6);

        $jenisBencana = $this->faker->randomElement([
            'Banjir', 'Tanah Longsor', 'Kebakaran', 'Gempa Bumi', 'Tsunami', 'Lainnya'
        ]);

        $status = $this->faker->randomElement([
            'Darurat', 'Dalam Proses', 'Aktif', 'Selesai'
        ]);

        return [
            'jenis_bencana' => $jenisBencana,
            'deskripsi'     => $this->faker->sentence(10),
            'latitude'      => $lat,
            'desa'          => $this->faker->city(),
            'kecamatan'     => $this->faker->city(),
            'jumlah_korban' => $this->faker->numberBetween(0, 100),
            'longitude'     => $lng,
            'waktu_kejadian'=> $this->faker->dateTimeBetween('-6 months', 'now'),
            'status'        => $status,
        ];
    }
}