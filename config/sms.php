<?php

return [

    'default' => env('SMS_DRIVER', 'rafikisms'),

    'drivers' => [

        'rafikisms' => [

            'api_key' => env('RAFIKI_SMS_API_KEY'),

            'url' => env(
                'RAFIKI_SMS_URL',
                'https://api.rafikisms.com/v1/vendor/send-sms'
            ),

            'sender' => env('RAFIKI_SMS_SENDER', 'LOANSYS'),

        ],

        'log' => [

            'enabled' => true,

        ],

    ],

    'templates' => [

        'normal_reminder' =>
            "Kumbusho: Ndugu {name}, malipo yako ya mkopo yenye thamani ya TZS {amount} yanatakiwa kulipwa tarehe {due_date}. Salio lililobaki ni TZS {outstanding}. Tafadhali lipa kwa wakati ili kuepuka adhabu.",

        'warning_reminder' =>
            "Onyo: Ndugu {name}, malipo yako ya mkopo yamechelewa kwa siku {days}. Kiasi kinachodaiwa ni TZS {outstanding}. Tafadhali fanya malipo haraka iwezekanavyo.",

        'final_notice' =>
            "Taarifa ya Mwisho: Ndugu {name}, mkopo wako umechelewa kwa siku {days}. Hili ni kumbusho la mwisho. Tafadhali wasiliana na afisa wa mikopo kupitia {officer_phone} mara moja.",

        'escalation' =>
            "Taarifa Muhimu: Ndugu {name}, kutokana na kutofanya malipo kwa wakati, suala la mkopo wako limefikishwa hatua nyingine za ufuatiliaji. Tafadhali wasiliana na afisa wa mikopo kupitia {officer_phone} mara moja.",

        'loan_approved' =>
            "Hongera {name}, ombi lako la mkopo limeidhinishwa. Kiasi: TZS {amount}. Tarehe ya mwisho ya marejesho: {due_date}.",

        'loan_rejected' =>
            "Samahani {name}, ombi lako la mkopo limekataliwa. Sababu: {reason}. Tafadhali wasiliana na afisa wa mikopo kwa maelezo zaidi.",

        'payment_received' =>
            "Asante {name}, tumepokea malipo yako ya TZS {amount_paid}. Salio lililobaki ni TZS {outstanding}.",

        'due_soon_reminder' =>
            "Kumbusho: Ndugu {name}, mkopo wako utastahili kulipwa ndani ya siku {days_left}. Kiasi: TZS {outstanding}. Tafadhali jiandae kufanya malipo.",

        'loan_completed' =>
            "Hongera {name}, mkopo wako umekamilika kikamilifu. Hakuna deni lililobaki. Asante kwa ushirikiano wako.",

    ],

];