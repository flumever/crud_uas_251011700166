<?php
namespace Database\Seeders;
use App\Models\Alat;
use Illuminate\Database\Seeder;
class AlatSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['00', 'Sunburst Semi-Hollow', 'Belmont', 'Gitar', 'Baik', 'Tersedia', 1955, 18500000, 'A vintage guitar with a warm, lived-in tone.'],
            ['01', 'Floral Parlor Acoustic', 'Harrow', 'Gitar', 'Baik', 'Tersedia', 1962, 4200000, 'A vintage guitar with a warm, lived-in tone.'],
            ['02', 'Weathered Dreadnought', 'Carlton', 'Gitar', 'Baik', 'Dipesan', 1969, 14000000, 'A vintage guitar with a warm, lived-in tone.'],
            ['03', 'Amber Sunset Electric', 'Starlite', 'Gitar', 'Baik', 'Tersedia', 1976, 9800000, 'A vintage guitar with a warm, lived-in tone.'],
            ['04', 'Travelling Parlor', 'Harrow', 'Gitar', 'Perlu Servis', 'Perawatan', 1983, 6500000, 'A vintage guitar with a warm, lived-in tone.'],
            ['05', 'Union Jack Electric', 'Monarch', 'Gitar', 'Baik', 'Tersedia', 1960, 7900000, 'A vintage guitar with a warm, lived-in tone.'],
            ['06', 'Tobacco Burst Single-Cut', 'Belmont', 'Gitar', 'Baik', 'Tersedia', 1967, 24000000, 'A vintage guitar with a warm, lived-in tone.'],
            ['07', 'Three-Tone Sunburst', 'Fender', 'Gitar', 'Baik', 'Dipesan', 1974, 32000000, 'A vintage guitar with a warm, lived-in tone.'],
            ['08', 'Walnut Spinet Piano', 'Whitmore', 'Keyboard', 'Baik', 'Tersedia', 1981, 21000000, 'A vintage keyboard with rich character.'],
            ['09', 'Burl Upright Piano', 'Ashford', 'Keyboard', 'Perlu Servis', 'Perawatan', 1958, 27000000, 'A vintage keyboard with rich character.'],
            ['10', 'Carved Oak Piano', 'Ashford', 'Keyboard', 'Baik', 'Tersedia', 1965, 48000000, 'A vintage keyboard with rich character.'],
            ['12', 'Ebony Parlor Upright', 'Whitmore', 'Keyboard', 'Baik', 'Tersedia', 1972, 39000000, 'A vintage keyboard with rich character.'],
            ['18', 'Gilded Upright Piano', 'Pressler', 'Keyboard', 'Baik', 'Dipesan', 1979, 29000000, 'A vintage keyboard with rich character.'],
            ['19', 'Home Electric Organ', 'Edwards', 'Keyboard', 'Baik', 'Tersedia', 1956, 8500000, 'A vintage keyboard with rich character.'],
            ['22', 'Wooden Stage Organ', 'Delmar', 'Keyboard', 'Perlu Servis', 'Perawatan', 1963, 36000000, 'A vintage keyboard with rich character.'],
            ['11', 'Marching Bass Drum', 'Regent', 'Drum', 'Baik', 'Tersedia', 1970, 3500000, 'A vintage drum set with a punchy vintage sound.'],
            ['13', 'Cherry Shell Kit', 'Kingsway', 'Drum', 'Baik', 'Tersedia', 1977, 17000000, 'A vintage drum set with a punchy vintage sound.'],
            ['14', 'Jazz Trio Kit', 'Hollywood', 'Drum', 'Baik', 'Dipesan', 1984, 12500000, 'A vintage drum set with a punchy vintage sound.'],
            ['15', 'Garage Band Kit', 'Regent', 'Drum', 'Baik', 'Tersedia', 1961, 6000000, 'A vintage drum set with a punchy vintage sound.'],
            ['16', 'Red Pearl Kit', 'Kingsway', 'Drum', 'Perlu Servis', 'Perawatan', 1968, 13000000, 'A vintage drum set with a punchy vintage sound.'],
            ['17', 'Club Session Kit', 'Premier', 'Drum', 'Baik', 'Tersedia', 1975, 15000000, 'A vintage drum set with a punchy vintage sound.'],
            ['20', 'Black Full Stack', 'Marshall', 'Amplifier', 'Baik', 'Tersedia', 1982, 26000000, 'A vintage amplifier with classic warmth.'],
            ['21', 'Studio Head Collection', 'Orange', 'Amplifier', 'Baik', 'Dipesan', 1959, 45000000, 'A vintage amplifier with classic warmth.'],
            ['23', 'Classic Half Stack', 'Marshall', 'Amplifier', 'Baik', 'Tersedia', 1966, 23000000, 'A vintage amplifier with classic warmth.'],
            ['24', 'Boutique Tweed Stack', 'Delmar', 'Amplifier', 'Perlu Servis', 'Perawatan', 1973, 19000000, 'A vintage amplifier with classic warmth.'],
            ['28', 'Road-Worn Stack', 'Marshall', 'Amplifier', 'Baik', 'Tersedia', 1980, 18000000, 'A vintage amplifier with classic warmth.'],
            ['30', 'Silverface Combo', 'Fender', 'Amplifier', 'Baik', 'Tersedia', 1957, 16000000, 'A vintage amplifier with classic warmth.'],
            ['25', 'Broadcast Ribbon Mic', 'Electro-Voice', 'Mikrofon', 'Baik', 'Dipesan', 1964, 7500000, 'A vintage microphone with old-radio charm.'],
            ['26', 'Chrome Crooner Mic', 'Starlite', 'Mikrofon', 'Baik', 'Tersedia', 1971, 3800000, 'A vintage microphone with old-radio charm.'],
            ['27', 'Radio Station Ribbon Mic', 'Monarch', 'Mikrofon', 'Perlu Servis', 'Perawatan', 1978, 11000000, 'A vintage microphone with old-radio charm.'],
            ['29', 'Deco Stand Mic', 'Starlite', 'Mikrofon', 'Baik', 'Tersedia', 1955, 4500000, 'A vintage microphone with old-radio charm.'],
        ] as [$f, $nama, $merk, $jenis, $kondisi, $status, $tahun, $harga, $desk]) {
            Alat::create(['gambar' => "assets/images/$f.jpg", 'nama_alat' => $nama, 'merk' => $merk, 'jenis' => $jenis, 'kondisi' => $kondisi,
                'status' => $status, 'tahun_beli' => $tahun, 'harga' => $harga, 'deskripsi' => $desk]);
        }
    }
}
