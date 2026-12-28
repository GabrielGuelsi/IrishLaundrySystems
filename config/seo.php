<?php

/*
| Page titles and meta descriptions — the approved metadata pack
| (ILS Website Delivery Control, Annex A, 05 Nov 2026).
|
| The only place for the title and description of a fixed page, keyed by path.
| 'sitemap' => [changefreq, priority] lists the page in /sitemap.xml; 'crumb' is its
| breadcrumb label when it differs from the URL. Products and posts are added to the
| sitemap from the database; an entry here overrides the text of a product page.
*/

return [

    'pages' => [

        // Commercial & service pages
        '/' => [
            'title' => 'Commercial Laundry Equipment & Engineering | Irish Laundry Systems',
            'description' => 'Commercial laundry equipment, installation, repairs, preventive maintenance and rental. Irish engineering expertise and long-term support since 1987.',
            'sitemap' => ['weekly', '1.0'],
        ],
        '/services' => [
            'title' => 'Commercial Laundry Services Ireland | Irish Laundry Systems',
            'description' => 'Commercial laundry repairs, preventive maintenance, equipment rental and aftercare. Practical support to keep equipment running and minimise disruption.',
            'sitemap' => ['monthly', '0.9'],
        ],
        '/preventive-maintenance' => [
            'title' => 'Preventive Maintenance Contracts | Irish Laundry Systems',
            'description' => 'Scheduled preventive maintenance for commercial laundry equipment. Plan servicing, protect equipment value and reduce unexpected disruption.',
            'sitemap' => ['monthly', '0.9'],
        ],
        '/equipment-rental' => [
            'title' => 'Commercial Laundry Equipment Rental Ireland | ILS',
            'description' => 'Rent commercial laundry equipment with lower upfront cost and planned maintenance support. Discuss equipment and rental options suited to your site.',
            'sitemap' => ['monthly', '0.9'],
        ],
        '/repairs-call-outs' => [
            'title' => 'Commercial Laundry Repairs Ireland | Irish Laundry Systems',
            'description' => 'Get commercial laundry repair and call-out support in Ireland. Irish Laundry Systems reviews equipment faults and site details before arranging repair support.',
            'crumb' => 'Repairs & Call-Outs',
            'sitemap' => ['monthly', '0.9'],
        ],
        '/support-aftercare' => [
            'title' => 'Commercial Laundry Aftercare & Parts | Irish Laundry Systems',
            'description' => 'Commercial laundry aftercare across Dublin and Ireland. Service history, parts support and equipment care for commercial laundry equipment already in use.',
            'crumb' => 'Support & Aftercare',
            'sitemap' => ['monthly', '0.8'],
        ],

        // Sector pages
        '/sectors' => [
            'title' => 'Commercial Laundry Support by Sector | ILS',
            'description' => 'Explore commercial laundry equipment, repairs, rental and maintenance for healthcare, nursing homes, hotels and industrial laundry facilities.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/sectors/healthcare' => [
            'title' => 'Healthcare Laundry Equipment & Support Ireland | ILS',
            'description' => 'Commercial laundry equipment, installation and engineering support for hospitals and healthcare facilities. Discuss servicing, maintenance and replacement needs.',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/sectors/hospitality' => [
            'title' => 'Hotel & Hospitality Laundry Support Ireland | ILS',
            'description' => 'Commercial laundry equipment and engineering support for hotels with in-house laundry. Plan installation, replacements, repairs and preventive maintenance.',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/sectors/care-facilities' => [
            'title' => 'Nursing Home Laundry Equipment & Support Ireland | ILS',
            'description' => 'Care facility laundry support — equipment selection, installation, service contracts, repairs, parts and aftercare for care facilities across Ireland.',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/sectors/commercial-industrial' => [
            'title' => 'Industrial Laundry Equipment & Support Ireland | ILS',
            'description' => 'Commercial and industrial laundry support — equipment, rental, service contracts, repairs, parts and aftercare for high-demand laundry operations across Ireland.',
            'crumb' => 'Commercial & Industrial',
            'sitemap' => ['monthly', '0.8'],
        ],

        // Equipment hub & categories
        '/equipment' => [
            'title' => 'Commercial Laundry Equipment Ireland | Sales & Rental | ILS',
            'description' => 'Explore commercial washers, tumble dryers, ironers and other professional laundry equipment, with installation advice and ongoing engineering support from ILS.',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/equipment/commercial-washers' => [
            'title' => 'Commercial Washing Machines Ireland | Irish Laundry Systems',
            'description' => 'Explore Electrolux Professional commercial washers, with practical advice on capacity, installation, servicing and long-term equipment support.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/tumble-dryers' => [
            'title' => 'Commercial Tumble Dryers Ireland | Irish Laundry Systems',
            'description' => 'Explore commercial tumble dryers for hotels, healthcare and laundry facilities. Equipment advice, installation and ongoing engineering support from ILS.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/ironers' => [
            'title' => 'Commercial Ironers & Flatwork Ironing | Irish Laundry Systems',
            'description' => 'Explore commercial ironers and flatwork ironing equipment for linen processing, with practical advice on selection, installation and long-term support.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/finishing-equipment' => [
            'title' => 'Commercial Laundry Finishing Equipment | Irish Laundry Systems',
            'description' => 'Explore commercial finishing equipment, ironing tables and presses for professional textile care, with equipment selection and installation guidance.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/drying-cabinets' => [
            'title' => 'Commercial Laundry Drying Cabinets | Irish Laundry Systems',
            'description' => 'Explore commercial drying cabinets for specialist garments and textiles, with practical advice on equipment selection, installation and support.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/barrier-washers' => [
            'title' => 'Barrier Washing Machines for Healthcare Laundry | ILS',
            'description' => 'Explore barrier washers for hygiene-sensitive laundry operations, with support for equipment selection, installation and aftercare from Irish Laundry Systems.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/compact-washers-dryers' => [
            'title' => 'Compact Commercial Washers & Dryers Ireland | ILS',
            'description' => 'Compact commercial washing machines and tumble dryers from Electrolux Professional Generation 7000. Explore under-counter options, installation and support in Ireland.',
            'crumb' => 'Compact Washers & Dryers',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/remanufactured-laundry-equipment' => [
            'title' => 'R+vive | Circular Manufacturing | Irish Laundry Systems',
            'description' => 'Discover Electrolux Professional R+vive and how industrial remanufacturing gives commercial washers a second life by recovering and reusing components.',
            'crumb' => 'R+vive',
            'sitemap' => ['monthly', '0.6'],
        ],
        '/equipment/semi-professional' => [
            'title' => 'Semi-Professional Laundry Equipment Ireland | myPRO XL',
            'description' => 'Step up from domestic laundry with Electrolux Professional myPRO XL, myPRO and myPROzip washers and dryers, supplied and supported by Irish Laundry Systems.',
            'crumb' => 'Semi-Professional',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/wet-cleaning' => [
            'title' => 'Professional Wet Cleaning Equipment | Irish Laundry Systems',
            'description' => 'Professional wet cleaning equipment for dry cleaners, garment care businesses and textile care sites. Lagoon Advanced Care supplied and supported by Irish Laundry Systems.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/accessories' => [
            'title' => 'Laundry Dosing, Detergents & Accessories | ILS',
            'description' => 'Explore commercial laundry accessories, detergent and dosing options for daily operations. Ask Irish Laundry Systems about equipment suitability and supply.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/equipment/one-connected' => [
            'title' => 'Electrolux Professional OnE Connected | ILS',
            'description' => 'Explore OnE Connected for compatible Electrolux Professional laundry equipment. Ask ILS about suitability, setup and ongoing support.',
            'crumb' => 'OnE Connected',
            'sitemap' => ['monthly', '0.7'],
        ],

        // Trust, resource, contact & special routes
        '/electrolux-partnership' => [
            'title' => 'Electrolux Professional Partner Ireland | Irish Laundry Systems',
            'description' => 'Irish Laundry Systems is an Authorised Electrolux Professional Partner, providing commercial laundry equipment, installation, engineering and long-term aftercare.',
            'sitemap' => ['monthly', '0.7'],
        ],
        '/about' => [
            'title' => 'About Irish Laundry Systems | Engineering-Led Since 1987 | ILS',
            'description' => 'Irish Laundry Systems has supported commercial laundry operations since 1987 with equipment, practical engineering, maintenance, repairs and aftercare.',
            'sitemap' => ['monthly', '0.6'],
        ],
        '/contact' => [
            'title' => 'Contact Irish Laundry Systems | Request an Assessment',
            'description' => 'Request an assessment for service contracts, rental options, breakdown support or equipment planning. We confirm next steps and availability once we have site details.',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/resources' => [
            'title' => 'Commercial Laundry Guides & Resources | ILS',
            'description' => 'Explore official Electrolux Professional brochures and commercial laundry guidance to help plan equipment, installation and operational requirements.',
            'sitemap' => ['monthly', '0.5'],
        ],
        '/request-assessment' => [
            'title' => 'Request a Service Assessment | ILS',
            'description' => 'Request a service assessment from Irish Laundry Systems. Tell us about your operation and we will respond with the next best step.',
            'crumb' => 'Request an Assessment',
            'sitemap' => ['monthly', '0.8'],
        ],
        '/privacy-policy' => [
            'title' => 'Privacy Policy | Irish Laundry Systems',
            'description' => 'Irish Laundry Systems privacy policy — how we collect, use and protect your personal data.',
            'sitemap' => ['yearly', '0.3'],
        ],
        '/equipment/accessories/detergents-consumables' => [
            'title' => 'Commercial Laundry Detergents & Consumables | ILS',
            'description' => 'Explore detergents and consumables for commercial laundry operations. Contact Irish Laundry Systems for information about suitable supply options.',
        ],

        // Product & range pages (Annex B, approved by ILS 06 Nov 2026)
        '/equipment/barrier-washers/wb6' => [
            'title' => 'WB6 Barrier Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WB6 barrier washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/barrier-washers/wb6-13' => [
            'title' => 'WB6-13 Barrier Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WB6-13 barrier washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/barrier-washers/wb6-20' => [
            'title' => 'WB6-20 Barrier Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WB6-20 barrier washer. Review technical information and request equipment advice from Irish Laundry Systems.',
        ],
        '/equipment/barrier-washers/wb6-35' => [
            'title' => 'WB6-35 Barrier Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WB6-35 barrier washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/barrier-washers/wb6-110' => [
            'title' => 'WB6-110 Barrier Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WB6-110 barrier washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/compact-washers-dryers/wp7-6' => [
            'title' => 'WP7-6 Compact 6 kg Commercial Washer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional Generation 7000 WP7-6 compact 6 kg washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/compact-washers-dryers/wp7-7' => [
            'title' => 'WP7-7 Compact 7 kg Commercial Washer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional Generation 7000 WP7-7 compact 7 kg washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/compact-washers-dryers/wp7-8' => [
            'title' => 'WP7-8 Compact 8 kg Commercial Washer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional Generation 7000 WP7-8 compact 8 kg washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/compact-washers-dryers/td7-7' => [
            'title' => 'TD7-7 Compact Commercial Tumble Dryer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional Generation 7000 TD7-7 compact tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/compact-washers-dryers/td7-8' => [
            'title' => 'TD7-8 Compact Commercial Tumble Dryer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional Generation 7000 TD7-8 compact tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/we1100p' => [
            'title' => 'myPRO XL WE1100P 12 kg Washer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional myPRO XL WE1100P 12 kg semi-professional washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/te1220e' => [
            'title' => 'myPRO XL TE1220E Electric Dryer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional myPRO XL TE1220E 12 kg electric vented dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/te1220g' => [
            'title' => 'myPRO XL TE1220G Gas Dryer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional myPRO XL TE1220G 12 kg gas vented dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/we2-9ps' => [
            'title' => 'myPRO Go WE2-9PS 9 kg Washer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Go WE2-9PS 9 kg semi-professional washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/td2-8ps' => [
            'title' => 'myPRO Go TD2-8PS Condenser Dryer | Electrolux | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Go TD2-8PS 8 kg condenser dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/ws6' => [
            'title' => 'WS6 Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional WS6 commercial washers. See technical information and request equipment guidance or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/wn6' => [
            'title' => 'WN6 Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional WN6 commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/wh6-cv' => [
            'title' => 'WH6-CV Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional WH6-CV commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/wh6-lac' => [
            'title' => 'WH6-LAC Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional WH6-LAC commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/wh6-lag' => [
            'title' => 'WH6-LAG Commercial Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional WH6-LAG commercial washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/w4-series' => [
            'title' => 'W4-Series Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional W4-Series commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/quickwash-qwc' => [
            'title' => 'Quickwash QWC Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional Quickwash QWC commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/commercial-washers/pw9c' => [
            'title' => 'PW9C Commercial Washers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional PW9C commercial washers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/standard-drying-cabinets' => [
            'title' => 'Standard Drying Cabinets | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional standard drying cabinets. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc6-4' => [
            'title' => 'DC6-4 Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC6-4 drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc6-8' => [
            'title' => 'DC6-8 Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC6-8 drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc6-14' => [
            'title' => 'DC6-14 Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC6-14 drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/heat-pump-drying-cabinets' => [
            'title' => 'Heat Pump Drying Cabinets | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional heat pump drying cabinets. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc6-14hp' => [
            'title' => 'DC6-14HP Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC6-14HP drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc7-4hp' => [
            'title' => 'DC7-4HP Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC7-4HP drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc7-4hph' => [
            'title' => 'DC7-4HPh Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC7-4HPh drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc7-8hp' => [
            'title' => 'DC7-8HP Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC7-8HP drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/dc7-10hp' => [
            'title' => 'DC7-10HP Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional DC7-10HP drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/1lzs03' => [
            'title' => '1LZS03 Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional 1LZS03 drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/drying-cabinets/workwear-drying-cabinet' => [
            'title' => 'Workwear Drying Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional workwear drying cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/traditional-form-finishers' => [
            'title' => 'Traditional Form Finishers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional traditional form finishers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/multi-form-finishers' => [
            'title' => 'Multi-Form Finishers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional multi-form finishers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/tensioning-form-finishers' => [
            'title' => 'Tensioning Form Finishers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional tensioning form finishers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/shirt-finisher' => [
            'title' => 'Shirt Finisher | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional shirt finisher. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/vacuum-ironing-tables' => [
            'title' => 'Vacuum Ironing Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional vacuum ironing tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/wet-cleaning-ironing-tables' => [
            'title' => 'Wet Cleaning Ironing Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional wet cleaning ironing tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/vac-blow-steaming-ironing-tables' => [
            'title' => 'Vac / Blow / Steaming Ironing Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional vac / blow / steaming ironing tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/rectangular-vacuum-ironing-tables' => [
            'title' => 'Rectangular Vacuum Ironing Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional rectangular vacuum ironing tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/vacuum-blowing-ironing-tables' => [
            'title' => 'Vacuum / Blowing Ironing Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional vacuum / blowing ironing tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/dry-work-presses-air-operated' => [
            'title' => 'Dry Work Presses · Air Operated | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional dry work presses · air operated. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/dry-work-presses-manually-operated' => [
            'title' => 'Dry Work Presses · Manually Operated | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional dry work presses · manually operated. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/laundry-presses-air-operated' => [
            'title' => 'Laundry Presses · Air Operated | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional laundry presses · air operated. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/laundry-presses-manually-operated' => [
            'title' => 'Laundry Presses · Manually Operated | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional laundry presses · manually operated. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/finishing-cabinets' => [
            'title' => 'Finishing Cabinets | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional finishing cabinets. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/rotary-finishing-cabinets' => [
            'title' => 'Rotary Finishing Cabinets | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional rotary finishing cabinets. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/spotting-tables' => [
            'title' => 'Spotting Tables | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional spotting tables. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/spotting-cabinet' => [
            'title' => 'Spotting Cabinet | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional spotting cabinet. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/steam-boilers' => [
            'title' => 'Steam Boilers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional steam boilers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/trouser-topper' => [
            'title' => 'Trouser Topper | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional trouser topper. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/finishing-equipment/trouser-topper-creased-trousers' => [
            'title' => 'Trouser Topper · Creased Trousers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional trouser topper · creased trousers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/ironers/line-6000-flatwork' => [
            'title' => 'Line 6000 Flatwork Ironers | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Line 6000 Flatwork Ironers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/ironers/cylinder-480mm' => [
            'title' => 'Ø 480 mm Cylinder Ironers | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Ø 480 mm Cylinder Ironers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/ironers/cylinder-330mm' => [
            'title' => 'Ø 330 mm Cylinder Ironers | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Ø 330 mm Cylinder Ironers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/ironers/bed-230mm' => [
            'title' => 'Ø 230 mm Bed-type Ironers | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Ø 230 mm Bed-type Ironers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/mypro-washer' => [
            'title' => 'myPRO Washer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Washer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/mypro-dryer' => [
            'title' => 'myPRO Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/mypro-xl' => [
            'title' => 'myPRO XL | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO XL. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/myprozip' => [
            'title' => 'myPROzip | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPROzip. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/mypro-finishing' => [
            'title' => 'myPRO Ironers / Light Finishing | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Ironers / Light Finishing. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/we170p' => [
            'title' => 'myPRO Edge Washer WE170P | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Edge Washer WE170P. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/we170v' => [
            'title' => 'myPRO Edge Washer WE170V | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Edge Washer WE170V. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/we2-9' => [
            'title' => 'myPRO Edge Washer WE2-9 | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Edge Washer WE2-9. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/te1120' => [
            'title' => 'Condense Dryer TE1120 | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Condense Dryer TE1120. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/te1120hp' => [
            'title' => 'Heat Pump Dryer TE1120HP | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Heat Pump Dryer TE1120HP. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/td2-8' => [
            'title' => 'Condense Dryer TD2-8 | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Condense Dryer TD2-8. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/td2-9hp' => [
            'title' => 'Heat Pump Dryer TD2-9HP | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Heat Pump Dryer TD2-9HP. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/is1103' => [
            'title' => 'myPRO Steam Ironer IS1103 | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Steam Ironer IS1103. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/semi-professional/is185' => [
            'title' => 'myPRO Steam Ironer IS185 | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional myPRO Steam Ironer IS185. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6' => [
            'title' => 'TD6 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-6' => [
            'title' => 'TD6-6 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-6 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-11' => [
            'title' => 'TD6-11 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-11 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-14' => [
            'title' => 'TD6-14 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-14 commercial tumble dryer. Review equipment information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-16' => [
            'title' => 'TD6-16 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-16 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-30' => [
            'title' => 'TD6-30 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-30 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-45' => [
            'title' => 'TD6-45 Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional TD6-45 commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-45sld' => [
            'title' => 'TD6-45SLD Commercial Tumble Dryer | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional TD6-45SLD commercial tumble dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/heat-pump' => [
            'title' => 'Line 6000 Heat Pump Dryer Variants | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional Line 6000 Heat Pump Dryer Variants. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/stacked-dryers' => [
            'title' => 'Line 6000 Stacked Dryer Variants | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional Line 6000 Stacked Dryer Variants. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/td6-lac' => [
            'title' => 'TD6-LAC Commercial Tumble Dryers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional TD6-LAC commercial tumble dryers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/quickdry-condense' => [
            'title' => 'Quickdry Condense | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional quickdry condense. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/pd9c' => [
            'title' => 'PD9C Compact Dryer | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional PD9C Compact Dryer. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/tumble-dryers/t-series' => [
            'title' => 'T-Series Tumble Dryers | Electrolux Professional | ILS',
            'description' => 'Explore Electrolux Professional T-Series Tumble Dryers. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],
        '/equipment/wet-cleaning/lagoon-advanced-care' => [
            'title' => 'Lagoon Advanced Care | Electrolux Professional | ILS',
            'description' => 'Explore the Electrolux Professional Lagoon Advanced Care. Review technical information and request advice or a quotation from Irish Laundry Systems.',
        ],

    ],

];
