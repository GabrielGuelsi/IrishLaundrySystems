<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Corrects machine data against the official Electrolux Professional data sheets (the PDFs linked on
 * each product page) and replaces photos that showed another machine or a logo.
 * Same values as config/equipment.php. Not reversible: the old values were wrong.
 */
return new class extends Migration
{
    private function specs(): array
    {
        return [
            'quickwash-qwc' => [
                'Main specification' => ['Drum volume' => '53 lt', 'Drum diameter' => '452 mm', 'Extraction' => '1300 rpm', 'G-factor' => '425'],
                'Dimensions' => ['Width' => '595 mm', 'Depth' => '681 mm', 'Height' => '832 mm'],
                'Drum' => ['Wash capacity, kg' => '5.5'],
            ],
            'pw9c' => [
                'Main specification' => ['Max. capacity, filling factor 1:9, kg' => '9', 'Certification' => 'ISO 9001; ISO 14001', 'Extraction' => '1015 rpm', 'G-factor' => '300'],
                'Dimensions' => ['Width' => '720 mm', 'Depth' => '1130 mm', 'Height' => '1113 mm'],
                'Drum' => ['Wash capacity, kg' => '9', 'Wash capacity, lb' => '20'],
            ],
            'mypro-xl' => [
                'Main specification' => ['Range' => 'myPRO XL', 'Type' => 'Semi-professional', 'Capacity' => '12 kg', 'Durability' => '15,000+ cycles per Electrolux Professional material', 'Noise' => 'Washing process 62 dB(A)', 'Install' => 'Freestanding'],
            ],
            'traditional-form-finishers' => [
                'Specifications' => ['Type' => 'Form & Shirt Finishers', 'Models' => 'FF1, FF2, FF3'],
                'FF1 — Connections' => ['Steam consumption, kg/h' => '15-18', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15'],
                'FF1 — Dimensions' => ['Width' => '530 mm', 'Depth' => '1200 mm', 'Height' => '1370 mm', 'Weight, net' => '97 kg', 'Weight, crated' => '137 kg'],
                'FF2 — Connections' => ['Air consumption, l/h' => '300', 'Steam consumption, kg/h' => '15-18', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FF2 — Dimensions' => ['Width' => '530 mm', 'Depth' => '1200 mm', 'Height' => '1370 mm', 'Weight, net' => '97 kg', 'Weight, crated' => '137 kg'],
                'FF3 — Connections' => ['Water supply, mm' => '12', 'Boiler drain, DN' => 'DN 15'],
                'FF3 — Dimensions' => ['Width' => '530 mm', 'Depth' => '1470 mm', 'Height' => '1490 mm', 'Weight, net' => '155 kg', 'Weight, crated' => '195 kg'],
            ],
            'multi-form-finishers' => [
                'Specifications' => ['Type' => 'Form & Shirt Finishers', 'Models' => 'FFM1, FFM2'],
                'FFM1 — Connections' => ['Air consumption, l/h' => '150', 'Steam consumption, kg/h' => '25-30', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FFM1 — Dimensions' => ['Width' => '2000 mm', 'Depth' => '1600 mm', 'Height' => '1700 mm', 'Weight, net' => '196 kg', 'Weight, crated' => '238 kg'],
                'FFM2 — Connections' => ['Air consumption, l/h' => '150', 'Water supply, mm' => '13', 'Boiler drain, DN' => 'DN 15'],
                'FFM2 — Dimensions' => ['Width' => '2000 mm', 'Depth' => '1600 mm', 'Height' => '1700 mm', 'Weight, net' => '218 kg', 'Weight, crated' => '260 kg'],
            ],
            'tensioning-form-finishers' => [
                'Specifications' => ['Type' => 'Form & Shirt Finishers', 'Models' => 'FFT6-WC'],
                'FFT6-WC — Connections' => ['Air consumption, l/min' => '5', 'Steam consumption, kg/h' => '15-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FFT6-WC — Dimensions' => ['Width' => '1314 mm', 'Depth' => '942 mm', 'Height' => '1560 mm', 'Weight, net' => '135 kg', 'Weight, crated' => '166 kg'],
            ],
            'vacuum-ironing-tables' => [
                'Specifications' => ['Type' => 'Ironing Tables', 'Models' => 'FIT1, FIT2A, FIT2B, FIT3A, FIT3B'],
                'FIT1 — Dimensions' => ['Width' => '1420 mm', 'Depth' => '440 mm', 'Height' => '850 mm', 'Weight, net' => '24.5 kg'],
                'FIT2A — Connections' => ['Air consumption, l/min' => '300', 'Steam consumption, kg/h' => '4', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FIT2A — Dimensions' => ['Width' => '1520 mm', 'Depth' => '435 mm', 'Height' => '920 mm', 'Weight, net' => '70 kg', 'Weight, crated' => '100 kg'],
                'FIT2B — Connections' => ['Air consumption, l/min' => '300', 'Rec. steam pressure, kPa' => '200-250', 'Water supply, mm' => '12', 'Boiler drain, DN' => 'DN 10'],
                'FIT2B — Dimensions' => ['Width' => '1600 mm', 'Depth' => '470 mm', 'Height' => '920 mm', 'Weight, net' => '105 kg', 'Weight, crated' => '135 kg'],
                'FIT3A — Dimensions' => ['Width' => '1390 mm', 'Depth' => '540 mm', 'Height' => '750-930 mm', 'Weight, net' => '56 kg', 'Weight, crated' => '71 kg', 'Shipping volume' => '0.53 m³'],
                'FIT3B — Dimensions' => ['Width' => '1630 mm', 'Depth' => '635 mm', 'Height' => '750-930 mm', 'Weight, net' => '62 kg', 'Weight, crated' => '77 kg', 'Shipping volume' => '0.76 m³'],
            ],
            'wet-cleaning-ironing-tables' => [
                'Specifications' => ['Type' => 'Ironing Tables', 'Models' => 'FIT1-WC, FIT2-WC'],
                'FIT1-WC — Connections' => ['Steam consumption, kg/h' => '3', 'Steam connection, DN' => 'DN 8', 'Rec. steam pressure, kPa' => '300-500', 'Condensate, DN' => 'DN 8'],
                'FIT1-WC — Dimensions' => ['Width' => '2135 mm', 'Depth' => '1435 mm', 'Height' => '1900-2080 mm', 'Weight, net' => '130 kg', 'Weight, crated' => '150 kg'],
                'FIT2-WC — Dimensions' => ['Width' => '2220 mm', 'Depth' => '1435 mm', 'Height' => '1900-2080 mm', 'Weight, net' => '170 kg', 'Weight, crated' => '190 kg'],
            ],
            'vac-blow-steaming-ironing-tables' => [
                'Specifications' => ['Type' => 'Ironing Tables', 'Models' => 'FIT4A, FIT4B'],
                'FIT4A — Connections' => ['Air consumption, l/min' => '120', 'Steam consumption, kg/h' => '3', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 6'],
                'FIT4A — Dimensions' => ['Width' => '1695 mm', 'Depth' => '500 mm', 'Height' => '2060 mm', 'Weight, net (with boiler)' => '180 kg', 'Weight, crated (with boiler)' => '210 kg'],
                'FIT4B — Connections' => ['Air consumption, l/min' => '120', 'Steam consumption, kg/h' => '3', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 6'],
                'FIT4B — Dimensions' => ['Width' => '1695 mm', 'Depth' => '500 mm', 'Height' => '2060 mm', 'Weight, net (with boiler)' => '180 kg', 'Weight, crated (with boiler)' => '210 kg'],
            ],
            'rectangular-vacuum-ironing-tables' => [
                'Specifications' => ['Type' => 'Ironing Tables', 'Models' => 'FIT5A, FIT5B'],
                'FIT5A — Connections' => ['Steam consumption, kg/h' => '3-5', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15'],
                'FIT5A — Dimensions' => ['Width' => '1200 mm', 'Depth' => '700 mm', 'Height' => '880 mm', 'Weight, net' => '150 kg', 'Weight, crated' => '185 kg'],
                'FIT5B — Connections' => ['Steam consumption, kg/h' => '3-5', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15'],
                'FIT5B — Dimensions' => ['Width' => '1600 mm', 'Depth' => '850 mm', 'Height' => '880 mm', 'Weight, net' => '150 kg', 'Weight, crated' => '185 kg'],
            ],
            'vacuum-blowing-ironing-tables' => [
                'Specifications' => ['Type' => 'Ironing Tables', 'Models' => 'FIT6A, FIT6B, FIT7'],
                'FIT6A — Connections' => ['Air consumption, l/min' => '120', 'Steam consumption, kg/h' => '3', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 6'],
                'FIT6A — Dimensions' => ['Width' => '2150 mm', 'Depth' => '470 mm', 'Height' => '1535 mm', 'Weight, net' => '180 kg', 'Weight, crated' => '210 kg'],
                'FIT6B — Connections' => ['Air consumption, l/min' => '120', 'Steam consumption, kg/h' => '3', 'Steam connection, DN' => 'DN 10', 'Rec. steam pressure, kPa' => '550', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 6'],
                'FIT6B — Dimensions' => ['Width' => '2150 mm', 'Depth' => '470 mm', 'Height' => '1535 mm', 'Weight, net' => '180 kg', 'Weight, crated' => '210 kg'],
                'FIT7 — Dimensions' => ['Width' => '530 mm', 'Depth' => '1535 mm', 'Height' => '2180 mm', 'Weight, net (with boiler)' => '117 kg', 'Weight, crated (with boiler)' => '142 kg', 'Weight, net (without boiler)' => '94 kg', 'Weight, crated (without boiler)' => '119 kg', 'Shipping volume' => '1.677 m³'],
            ],
            'dry-work-presses-air-operated' => [
                'Specifications' => ['Type' => 'Presses', 'Models' => 'FPA1-D, FPA2-D, FPA3-D, FPA4-D'],
                'FPA1-D — Connections' => ['Air consumption, l/min' => '60', 'Steam consumption, kg/h' => '20', 'Vacuum air, m³/h' => '400', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10', 'Central vacuum, mm' => '100', 'Vacuum depression, mm H₂O' => '250'],
                'FPA1-D — Dimensions' => ['Width' => '1450 mm', 'Depth' => '1100 mm', 'Height' => '1450 mm', 'Weight, net' => '226 kg', 'Weight, crated' => '294 kg'],
                'FPA2-D — Connections' => ['Air consumption, l/h' => '400', 'Steam consumption, kg/h' => '14-25', 'Vacuum air, m³/h' => '900', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10', 'Central vacuum, mm' => '100', 'Vacuum depression, mm H₂O' => '10-20'],
                'FPA2-D — Dimensions' => ['Width' => '1450 mm', 'Depth' => '1135 mm', 'Height' => '1450 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
                'FPA3-D — Connections' => ['Air consumption, l/h' => '400', 'Steam consumption, kg/h' => '14-25', 'Vacuum air, m³/h' => '900', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10', 'Central vacuum, mm' => '100', 'Vacuum depression, mm H₂O' => '10-20'],
                'FPA3-D — Dimensions' => ['Width' => '1450 mm', 'Depth' => '1135 mm', 'Height' => '1450 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
                'FPA4-D — Connections' => ['Air consumption, l/h' => '400', 'Steam consumption, kg/h' => '14-25', 'Vacuum air, m³/h' => '900', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10', 'Central vacuum, mm' => '100', 'Vacuum depression, mm H₂O' => '10-20'],
                'FPA4-D — Dimensions' => ['Width' => '1450 mm', 'Depth' => '1135 mm', 'Height' => '1450 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
            ],
            'dry-work-presses-manually-operated' => [
                'Specifications' => ['Type' => 'Presses', 'Models' => 'FPM1-D, FPM2-D, FPM3-D, FPM4-D'],
                'FPM1-D — Connections' => ['Steam consumption, kg/h' => '14-25', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15'],
                'FPM1-D — Dimensions' => ['Width' => '1470 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
                'FPM2-D — Connections' => ['Steam consumption, kg/h' => '14-25', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15'],
                'FPM2-D — Dimensions' => ['Width' => '1470 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
                'FPM3-D — Connections' => ['Steam consumption, kg/h' => '14-25', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15'],
                'FPM3-D — Dimensions' => ['Width' => '1470 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
                'FPM4-D — Connections' => ['Steam consumption, kg/h' => '14-25', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15'],
                'FPM4-D — Dimensions' => ['Width' => '1470 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '279 kg', 'Weight, crated' => '330 kg'],
            ],
            'laundry-presses-air-operated' => [
                'Specifications' => ['Type' => 'Presses', 'Models' => 'FPA1-WC, FPA2-WC, FPA3-WC, FPA4-WC, FPA5-WC, FPA6-WC'],
                'FPA1-WC — Connections' => ['Air consumption, l/cycle' => '6', 'Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '700', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA1-WC — Dimensions' => ['Width' => '1250 mm', 'Depth' => '920 mm', 'Height' => '1250 mm', 'Weight, net' => '326 kg', 'Weight, crated' => '356 kg'],
                'FPA2-WC — Connections' => ['Air consumption, l/cycle' => '6', 'Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '700', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA2-WC — Dimensions' => ['Width' => '1250 mm', 'Depth' => '920 mm', 'Height' => '1250 mm', 'Weight, net' => '326 kg', 'Weight, crated' => '356 kg'],
                'FPA3-WC — Connections' => ['Air consumption, l/cycle' => '6', 'Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '700', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA3-WC — Dimensions' => ['Width' => '1250 mm', 'Depth' => '920 mm', 'Height' => '1250 mm', 'Weight, net' => '326 kg', 'Weight, crated' => '356 kg'],
                'FPA4-WC — Connections' => ['Air consumption, l/cycle' => '29', 'Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '700', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA4-WC — Dimensions' => ['Width' => '1250 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '400 kg', 'Weight, crated' => '430 kg'],
                'FPA5-WC — Connections' => ['Air consumption, l/min' => '60', 'Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA5-WC — Dimensions' => ['Width' => '1450 mm', 'Depth' => '1100 mm', 'Height' => '1450 mm', 'Weight, net' => '226 kg', 'Weight, crated' => '294 kg'],
                'FPA6-WC — Connections' => ['Air consumption, l/min' => '50', 'Steam consumption, kg/h' => '12-13', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FPA6-WC — Dimensions' => ['Width' => '970 mm', 'Depth' => '1135 mm', 'Height' => '1220 mm', 'Weight, net' => '300 kg', 'Weight, crated' => '360 kg'],
            ],
            'laundry-presses-manually-operated' => [
                'Specifications' => ['Type' => 'Presses', 'Models' => 'FPM-WC'],
                'FPM-WC — Connections' => ['Steam consumption, kg/h' => '20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15'],
                'FPM-WC — Dimensions' => ['Width' => '1470 mm', 'Depth' => '1135 mm', 'Height' => '1270 mm', 'Weight, net' => '226 kg', 'Weight, crated' => '294 kg'],
            ],
            'finishing-cabinets' => [
                'Specifications' => ['Type' => 'Finishing Cabinets', 'Models' => 'FC48'],
                'FC48 — Connections' => ['Steam consumption, kg/h' => '5', 'Steam connection, DN' => 'DN 20', 'Rec. steam pressure, kPa' => '600-1000', 'Condensate, DN' => 'DN 15'],
                'FC48 — Dimensions' => ['Width' => '870 mm', 'Depth' => '1300 mm', 'Height' => '1975 mm', 'Weight, net' => '320 kg', 'Weight, crated' => '450 kg'],
            ],
            'rotary-finishing-cabinets' => [
                'Specifications' => ['Type' => 'Finishing Cabinets', 'Models' => 'FRC1, FRC2, FRC3'],
                'FRC1 — Connections' => ['Steam consumption, kg/h' => '16-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15'],
                'FRC1 — Dimensions' => ['Width' => '1100 mm', 'Depth' => '1050 mm', 'Height' => '2040 mm', 'Weight, net' => '205 kg', 'Weight, crated' => '235 kg'],
                'FRC2 — Connections' => ['Steam consumption, kg/h' => '16-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15'],
                'FRC2 — Dimensions' => ['Width' => '1100 mm', 'Depth' => '1050 mm', 'Height' => '2040 mm', 'Weight, net' => '270 kg', 'Weight, crated' => '300 kg'],
                'FRC3 — Connections' => ['Steam consumption, kg/h' => '16-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500', 'Condensate, DN' => 'DN 15'],
                'FRC3 — Dimensions' => ['Width' => '1100 mm', 'Depth' => '1050 mm', 'Height' => '2040 mm', 'Weight, net' => '205 kg', 'Weight, crated' => '235 kg'],
            ],
            'spotting-tables' => [
                'Specifications' => ['Type' => 'Spotting Tables', 'Models' => 'FSU1, FSU2, FSU3, FSU7'],
                'FSU1 — Connections' => ['Air consumption, l/min' => '100-200', 'Compressed air, DN' => 'DN 6'],
                'FSU1 — Dimensions' => ['Width' => '1440 mm', 'Depth' => '700 mm', 'Height' => '1650 mm', 'Weight, net' => '40 kg', 'Weight, crated' => '70 kg'],
                'FSU2 — Dimensions' => ['Width' => '1440 mm', 'Depth' => '700 mm', 'Weight, net' => '30 kg', 'Weight, crated' => '60 kg'],
                'FSU3 — Connections' => ['Air consumption, l/min' => '100-150', 'Steam consumption, kg/h' => '5-10', 'Vacuum air, m³/h' => '150', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-500', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FSU3 — Dimensions' => ['Width' => '1440 mm', 'Depth' => '420 mm', 'Height' => '920 mm', 'Weight, net' => '70 kg', 'Weight, crated' => '100 kg'],
                'FSU7 — Dimensions' => ['Width' => '505 mm', 'Depth' => '1450 mm', 'Height' => '1800 mm', 'Weight, net' => '97 kg', 'Weight, crated' => '122 kg', 'Shipping volume' => '1.187 m³'],
            ],
            'spotting-cabinet' => [
                'Specifications' => ['Type' => 'Spotting Tables & Cabinets', 'Models' => 'FSU4'],
                'FSU4 — Connections' => ['Air consumption, l/min' => '150-200', 'Steam consumption, l/h' => '3-5', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '400-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 10'],
                'FSU4 — Dimensions' => ['Width' => '1060 mm', 'Depth' => '530 mm', 'Height' => '1500 mm', 'Weight, net' => '170 kg', 'Weight, crated' => '202 kg'],
            ],
            'steam-boilers' => [
                'Specifications' => ['Type' => 'Steam Boilers', 'Models' => 'FSB3.3, FSB18C, FSB24C'],
                'FSB3.3 — Connections' => ['Steam output, kg/h' => '4.5', 'Working pressure, kPa' => '280', 'Water supply, mm' => '13', 'Boiler drain, DN' => 'DN 15'],
                'FSB3.3 — Dimensions' => ['Width' => '420 mm', 'Depth' => '380 mm', 'Height' => '1400 mm', 'Weight, net' => '73 kg', 'Weight, crated' => '78 kg'],
                'FSB18C — Connections' => ['Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500'],
                'FSB18C — Dimensions' => ['Width' => '550 mm', 'Depth' => '810 mm', 'Height' => '1230 mm', 'Weight, net' => '110 kg'],
                'FSB24C — Dimensions' => ['Width' => '550 mm', 'Depth' => '810 mm', 'Height' => '1230 mm', 'Weight, net' => '110 kg'],
            ],
            'trouser-topper' => [
                'Specifications' => ['Type' => 'Trouser Toppers', 'Models' => 'FTT1'],
                'FTT1 — Connections' => ['Air consumption, l/min' => '40', 'Steam consumption, kg/h' => '15-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FTT1 — Dimensions' => ['Width' => '885 mm', 'Depth' => '905 mm', 'Height' => '2025 mm', 'Weight, net' => '170 kg', 'Weight, crated' => '190 kg'],
            ],
            'trouser-topper-creased-trousers' => [
                'Specifications' => ['Type' => 'Trouser Toppers', 'Models' => 'FTT2'],
                'FTT2 — Connections' => ['Air consumption, l/min' => '40', 'Steam consumption, kg/h' => '15-20', 'Steam connection, DN' => 'DN 15', 'Rec. steam pressure, kPa' => '500-600', 'Condensate, DN' => 'DN 15', 'Compressed air, DN' => 'DN 8'],
                'FTT2 — Dimensions' => ['Width' => '915 mm', 'Depth' => '1135 mm', 'Height' => '2025 mm', 'Weight, net' => '170 kg', 'Weight, crated' => '190 kg'],
            ],

            // Pages that showed the figures of the whole range; now the sizes each card covers (not in config/equipment.php).
            'wb6-13' => [
                'Main specification' => ['Range' => 'Line 6000 Evolution', 'Type' => 'Barrier (hygiene) washer', 'Capacity' => '13 – 18 kg', 'Models' => 'WB6-13, WB6-18', 'Hygiene' => 'Clean / dirty side separation'],
                'Dimensions' => ['Footprint' => 'Through-wall barrier install', 'Installation' => 'Built into hygiene barrier'],
            ],
            'wb6-20' => [
                'Main specification' => ['Range' => 'Line 6000 Evolution', 'Type' => 'Barrier (hygiene) washer', 'Capacity' => '20 – 27 kg', 'Models' => 'WB6-20, WB6-27', 'Hygiene' => 'Clean / dirty side separation'],
                'Dimensions' => ['Footprint' => 'Through-wall barrier install', 'Installation' => 'Built into hygiene barrier'],
            ],
            'wb6-35' => [
                'Main specification' => ['Range' => 'Line 6000 Evolution', 'Type' => 'Barrier (hygiene) washer', 'Capacity' => '35 – 70 kg', 'Models' => 'WB6-35, WB6-50, WB6-70', 'Hygiene' => 'Clean / dirty side separation'],
                'Dimensions' => ['Footprint' => 'Through-wall barrier install', 'Installation' => 'Built into hygiene barrier'],
            ],
            'wb6-110' => [
                'Main specification' => ['Range' => 'Line 6000 Evolution', 'Type' => 'Barrier (hygiene) washer', 'Capacity' => '90 – 110 kg', 'Models' => 'WB6-90, WB6-110', 'Hygiene' => 'Clean / dirty side separation'],
                'Dimensions' => ['Footprint' => 'Through-wall barrier install', 'Installation' => 'Built into hygiene barrier'],
            ],
            'dc6-4' => [
                'Main specification' => ['Type' => 'Drying cabinet', 'Range' => 'Standard', 'Model' => 'DC6-4', 'Capacity' => '4 kg', 'Strength' => 'Gentle, mechanical-action-free drying'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing'],
            ],
            'dc6-8' => [
                'Main specification' => ['Type' => 'Drying cabinet', 'Range' => 'Standard', 'Model' => 'DC6-8', 'Capacity' => '8 kg', 'Strength' => 'Gentle, mechanical-action-free drying'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing'],
            ],
            'dc6-14' => [
                'Main specification' => ['Type' => 'Drying cabinet', 'Range' => 'Standard', 'Model' => 'DC6-14', 'Capacity' => '10 kg', 'Strength' => 'Gentle, mechanical-action-free drying'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing'],
            ],
            'dc6-14hp' => [
                'Main specification' => ['Type' => 'Heat pump drying cabinet', 'Model' => 'DC6-14HP', 'Capacity' => '10 kg', 'Efficiency' => 'Heat pump — lower drying energy'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing, no exhaust'],
            ],
            'dc7-4hp' => [
                'Main specification' => ['Type' => 'Heat pump drying cabinet', 'Model' => 'DC7-4HP', 'Capacity' => '4 kg', 'Efficiency' => 'Heat pump — lower drying energy'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing, no exhaust'],
            ],
            'dc7-4hph' => [
                'Main specification' => ['Type' => 'Heat pump drying cabinet', 'Model' => 'DC7-4HPh', 'Capacity' => '4 kg', 'Efficiency' => 'Heat pump — lower drying energy'],
                'Dimensions' => ['Type' => 'Cabinet', 'Installation' => 'Floor-standing, no exhaust'],
            ],
            'td6-6' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '6 – 7 kg', 'Models' => 'TD6-6, TD6-7', 'Control' => 'CompassPro', 'Key features' => 'Residual Moisture Control', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented / condense options'],
            ],
            'td6-11' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '11.1 kg (1:18); 9.1 kg (1:22)', 'Model' => 'TD6-11', 'Drum volume' => '200 L', 'Control' => 'CompassPro', 'Key features' => 'Heat pump, Eco Program', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Heat pump, no exhaust'],
            ],
            'td6-14' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '14.2 kg (1:18); 11.6 kg (1:22)', 'Model' => 'TD6-14', 'Drum volume' => '255 L', 'Control' => 'CompassPro', 'Key features' => 'Moisture Balance, Drum Speed', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented / heat pump options'],
            ],
            'td6-16' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '16 – 20 kg', 'Models' => 'TD6-16, TD6-20', 'Control' => 'CompassPro', 'Key features' => 'Moisture Balance, Drum Speed', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented / heat pump options'],
            ],
            'td6-30' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '30 – 37 kg', 'Models' => 'TD6-30, TD6-37', 'Control' => 'CompassPro', 'Key features' => 'Moisture Balance, Drum Speed', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented'],
            ],
            'td6-45' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '50 kg (1:18); 45 kg (1:20)', 'Model' => 'TD6-45', 'Drum volume' => '900 L', 'Control' => 'CompassPro', 'Key features' => 'Moisture Balance, Drum Speed', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented'],
            ],
            'td6-45sld' => [
                'Main specification' => ['Range' => 'Line 6000', 'Type' => 'Single pocket tumble dryer', 'Capacity' => '45 – 60 kg', 'Models' => 'TD6-45SLD, TD6-60SLD', 'Control' => 'CompassPro', 'Key features' => 'Moisture Balance, Drum Speed', 'Certification' => 'ERGOCERT ergonomics'],
                'Dimensions' => ['Footprint' => 'Floor-standing', 'Installation' => 'Vented'],
            ],

            // Added through the admin, so it is in the production database only.
            'shirt-finisher' => [
                'Specifications' => ['Type' => 'Form & Shirt Finishers', 'Models' => 'FSF3'],
                'FSF3 — Connections' => ['Air consumption, l/min' => '42', 'Steam consumption, kg/h' => '24-27', 'Steam connection' => '1/2"', 'Rec. steam pressure, kPa' => '500-700', 'Condensate' => '2 x 1/2"', 'Compressed air, DN' => 'DN 15'],
                'FSF3 — Dimensions' => ['Width' => '2400 mm', 'Depth' => '1230 mm', 'Height' => '1870 mm', 'Weight, net' => '675 kg', 'Weight, crated' => '775 kg', 'Shipping volume' => '5.04 m³'],
            ],
        ];
    }

    private function photos(): array
    {
        return [
            'lagoon-advanced-care' => 'images/pages/wet-cleaning/lagoon-advanced-care-internal.webp',
            'mypro-dryer' => 'images/pages/semi-professional/mypro-dryer-td2-8.webp',
            'myprozip' => 'images/pages/semi-professional/myprozip-washer-dryer.webp',
            'detergents-consumables' => 'images/pages/accessories/line6000-detergents.webp',
            // Added through the admin, so it is in the production database only.
            'shirt-finisher' => 'images/pages/finishing-equipment/FSF3.jpg',
        ];
    }

    public function up(): void
    {
        foreach ($this->specs() as $slug => $specs) {
            DB::table('equipment')->where('slug', $slug)->update(['specs' => json_encode($specs), 'updated_at' => now()]);
        }
        foreach ($this->photos() as $slug => $path) {
            DB::table('equipment')->where('slug', $slug)->update(['image_path' => $path, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        //
    }
};
