<?php

namespace Tests\Unit;

use App\Support\WilayahNtt;
use PHPUnit\Framework\TestCase;

class WilayahNttTest extends TestCase
{
    public function test_normalizes_common_spellings(): void
    {
        $cases = [
            'Kab Kupang' => 'Kabupaten Kupang',
            'Kab. Kupang' => 'Kabupaten Kupang',
            'Kota Kupang' => 'Kota Kupang',
            'Belu' => 'Kabupaten Belu',
            'Kab. Belu' => 'Kabupaten Belu',
            'Kab. TTS' => 'Kabupaten Timor Tengah Selatan',
            'TTU' => 'Kabupaten Timor Tengah Utara',
            'Rote' => 'Kabupaten Rote Ndao',
            'Kab. Rote Ndao' => 'Kabupaten Rote Ndao',
            'Sabu' => 'Kabupaten Sabu Raijua',
            'Negekeo' => 'Kabupaten Nagekeo',
            'Manggarai Barat' => 'Kabupaten Manggarai Barat',
            'Sumba Tengah' => 'Kabupaten Sumba Tengah',
            '  Kabupaten   Sikka ' => 'Kabupaten Sikka',
            ' Pulau Flores' => null,
            'Pulau Timor' => null,
            '-' => null,
            '' => null,
        ];

        foreach ($cases as $input => $expected) {
            $this->assertSame($expected, WilayahNtt::normalize($input), "input: '{$input}'");
        }
        $this->assertCount(22, WilayahNtt::REGENCIES);
    }
}
