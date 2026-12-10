<?php

namespace App\Support;

/**
 * Coordinates for Malaysian states and common towns, used by the map.
 *
 * When an NPO does not drop a pin, guess() finds a town name inside the
 * venue text (e.g. "Food Bank Hub, Seksyen 7, Shah Alam" → Shah Alam).
 * If no town matches, the pin goes on the state capital.
 * No external geocoding service is called, so it works offline and costs nothing.
 */
class MalaysiaPlaces
{
    /** state => [capital lat, capital lng, map zoom that shows the whole state] */
    public const STATES = [
        'Johor'             => [1.4927, 103.7414, 8],
        'Kedah'             => [6.1248, 100.3678, 9],
        'Kelantan'          => [6.1254, 102.2381, 8],
        'Melaka'            => [2.1896, 102.2501, 10],
        'Negeri Sembilan'   => [2.7297, 101.9381, 9],
        'Pahang'            => [3.8077, 103.3260, 8],
        'Perak'             => [4.5975, 101.0901, 8],
        'Perlis'            => [6.4414, 100.1986, 10],
        'Pulau Pinang'      => [5.4141, 100.3288, 10],
        'Sabah'             => [5.9804, 116.0735, 7],
        'Sarawak'           => [1.5535, 110.3593, 7],
        'Selangor'          => [3.0733, 101.5185, 9],
        'Terengganu'        => [5.3296, 103.1370, 8],
        'W.P. Kuala Lumpur' => [3.1390, 101.6869, 12],
        'W.P. Labuan'       => [5.2831, 115.2308, 12],
        'W.P. Putrajaya'    => [2.9264, 101.6964, 13],
    ];

    /** town => [lat, lng, state]. Add your own towns here if pins land on the capital too often. */
    public const TOWNS = [
        // Selangor
        'Shah Alam'         => [3.0733, 101.5185, 'Selangor'],
        'Petaling Jaya'     => [3.1073, 101.6067, 'Selangor'],
        'Subang Jaya'       => [3.0567, 101.5851, 'Selangor'],
        'Klang'             => [3.0449, 101.4456, 'Selangor'],
        'Kuala Selangor'    => [3.3404, 101.2503, 'Selangor'],
        'Kajang'            => [2.9927, 101.7909, 'Selangor'],
        'Bangi'             => [2.9147, 101.7772, 'Selangor'],
        'Puchong'           => [3.0257, 101.6178, 'Selangor'],
        'Rawang'            => [3.3213, 101.5767, 'Selangor'],
        'Sepang'            => [2.6928, 101.7500, 'Selangor'],
        // Kuala Lumpur
        'Kuala Lumpur'      => [3.1390, 101.6869, 'W.P. Kuala Lumpur'],
        'Chow Kit'          => [3.1636, 101.6982, 'W.P. Kuala Lumpur'],
        'Cheras'            => [3.1069, 101.7258, 'W.P. Kuala Lumpur'],
        'Bangsar'           => [3.1300, 101.6790, 'W.P. Kuala Lumpur'],
        'Taman Tun Dr Ismail' => [3.1460, 101.6250, 'W.P. Kuala Lumpur'],
        'TTDI'              => [3.1460, 101.6250, 'W.P. Kuala Lumpur'],
        'Kepong'            => [3.2100, 101.6360, 'W.P. Kuala Lumpur'],
        'Setapak'           => [3.1960, 101.7130, 'W.P. Kuala Lumpur'],
        'Brickfields'       => [3.1300, 101.6850, 'W.P. Kuala Lumpur'],
        // Putrajaya & Labuan
        'Putrajaya'         => [2.9264, 101.6964, 'W.P. Putrajaya'],
        'Presint'           => [2.9264, 101.6964, 'W.P. Putrajaya'],
        'Labuan'            => [5.2831, 115.2308, 'W.P. Labuan'],
        // Pulau Pinang
        'George Town'       => [5.4141, 100.3288, 'Pulau Pinang'],
        'Butterworth'       => [5.3991, 100.3638, 'Pulau Pinang'],
        'Bayan Lepas'       => [5.2945, 100.2593, 'Pulau Pinang'],
        'Bukit Mertajam'    => [5.3631, 100.4667, 'Pulau Pinang'],
        'Balik Pulau'       => [5.3500, 100.2333, 'Pulau Pinang'],
        // Perak
        'Ipoh'              => [4.5975, 101.0901, 'Perak'],
        'Taiping'           => [4.8506, 100.7408, 'Perak'],
        'Teluk Intan'       => [4.0259, 101.0213, 'Perak'],
        'Kampar'            => [4.3080, 101.1530, 'Perak'],
        'Lumut'             => [4.2320, 100.6290, 'Perak'],
        // Kelantan
        'Kota Bharu'        => [6.1254, 102.2381, 'Kelantan'],
        'Pasir Mas'         => [6.0493, 102.1399, 'Kelantan'],
        'Tumpat'            => [6.1978, 102.1710, 'Kelantan'],
        'Kuala Krai'        => [5.5311, 102.2010, 'Kelantan'],
        // Johor
        'Johor Bahru'       => [1.4927, 103.7414, 'Johor'],
        'Batu Pahat'        => [1.8548, 102.9325, 'Johor'],
        'Muar'              => [2.0442, 102.5689, 'Johor'],
        'Kluang'            => [2.0251, 103.3328, 'Johor'],
        'Segamat'           => [2.5148, 102.8158, 'Johor'],
        'Skudai'            => [1.5330, 103.6580, 'Johor'],
        // Sarawak
        'Kuching'           => [1.5535, 110.3593, 'Sarawak'],
        'Miri'              => [4.3995, 113.9914, 'Sarawak'],
        'Sibu'              => [2.2873, 111.8305, 'Sarawak'],
        'Bintulu'           => [3.1714, 113.0419, 'Sarawak'],
        // Sabah
        'Kota Kinabalu'     => [5.9804, 116.0735, 'Sabah'],
        'Sandakan'          => [5.8394, 118.1172, 'Sabah'],
        'Tawau'             => [4.2448, 117.8911, 'Sabah'],
        'Lahad Datu'        => [5.0268, 118.3270, 'Sabah'],
        // Melaka
        'Melaka City'       => [2.1896, 102.2501, 'Melaka'],
        'Bandar Hilir'      => [2.1910, 102.2490, 'Melaka'],
        'Alor Gajah'        => [2.3804, 102.2089, 'Melaka'],
        'Jasin'             => [2.3090, 102.4310, 'Melaka'],
        // Negeri Sembilan
        'Seremban'          => [2.7297, 101.9381, 'Negeri Sembilan'],
        'Port Dickson'      => [2.5225, 101.7963, 'Negeri Sembilan'],
        'Nilai'             => [2.8167, 101.8000, 'Negeri Sembilan'],
        // Pahang
        'Kuantan'           => [3.8077, 103.3260, 'Pahang'],
        'Temerloh'          => [3.4486, 102.4176, 'Pahang'],
        'Bentong'           => [3.5222, 101.9083, 'Pahang'],
        'Cameron Highlands' => [4.4718, 101.3767, 'Pahang'],
        // Terengganu
        'Kuala Terengganu'  => [5.3296, 103.1370, 'Terengganu'],
        'Kemaman'           => [4.2333, 103.4167, 'Terengganu'],
        'Dungun'            => [4.7570, 103.4160, 'Terengganu'],
        // Kedah & Perlis
        'Alor Setar'        => [6.1248, 100.3678, 'Kedah'],
        'Sungai Petani'     => [5.6470, 100.4877, 'Kedah'],
        'Kulim'             => [5.3650, 100.5617, 'Kedah'],
        'Langkawi'          => [6.3500, 99.8000, 'Kedah'],
        'Kangar'            => [6.4414, 100.1986, 'Perlis'],
        'Arau'              => [6.4297, 100.2700, 'Perlis'],
    ];

    /**
     * Best guess for a venue: a town named in the text (same state first), else the state capital.
     *
     * @return array{0: float, 1: float}|null  [lat, lng], or null for an unknown state
     */
    public static function guess(?string $location, ?string $state): ?array
    {
        $text = mb_strtolower((string) $location);

        // Longest names first, so "Kuala Terengganu" wins over a shorter name inside it.
        $towns = self::TOWNS;
        uksort($towns, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        if ($text !== '') {
            foreach ($towns as $name => [$lat, $lng, $townState]) {
                if ($townState === $state && preg_match('/\b'.preg_quote(mb_strtolower($name), '/').'\b/u', $text)) {
                    return [$lat, $lng];
                }
            }
        }

        if (isset(self::STATES[$state])) {
            return [self::STATES[$state][0], self::STATES[$state][1]];
        }

        return null;
    }

    /** For the NPO pin picker: state => [lat, lng, zoom]. */
    public static function stateViews(): array
    {
        return self::STATES;
    }
}