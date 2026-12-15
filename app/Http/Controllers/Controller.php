<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Validācijas ziņojumi latviešu valodā. */
    protected function lv(): array
    {
        return [
            'required' => 'Šis lauks ir obligāts.',
            'numeric'  => 'Jāievada skaitlis.',
            'integer'  => 'Jāievada vesels skaitlis.',
            'min'      => 'Vērtība ir pārāk maza.',
            'max'      => 'Vērtība ir pārāk liela.',
            'unique'   => 'Šāda vērtība jau eksistē.',
            'exists'   => 'Izvēlētā vērtība nav derīga.',
            'date'     => 'Nederīgs datums.',
            'file'     => 'Jāizvēlas fails.',
            'string'   => 'Nederīgs teksts.',
        ];
    }
}
