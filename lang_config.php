<?php
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';

$texts = [
    'en' => [
        'title' => 'Skilled Talent. Real Opportunities',
        'sub' => 'Connecting skilled workers with the best opportunities across the nation.',
        'btn_worker' => 'Register as Worker',
        'btn_job' => 'Post a Job',
        'btn_search' => 'Search Workers',
        'why' => 'Why Choose Us?',
    ],
    'si' => [
        'title' => 'ශ්‍රී ලංකාවේ ඔබේ සිහින රැකියාව සොයා ගන්න',
        'sub' => 'දක්ෂ සේවකයින් රට පුරා ඇති හොඳම අවස්ථාවන් සමඟ සම්බන්ධ කිරීම.',
        'btn_worker' => 'සේවකයෙකු ලෙස ලියාපදිංචි වන්න',
        'btn_job' => 'රැකියාවක් පළ කරන්න',
        'btn_search' => 'සේවකයින් සොයන්න',
        'why' => 'අපව තෝරා ගන්නේ ඇයි?',
    ],
    'ta' => [
        'title' => 'இலங்கையில் உங்கள் கனவு வேலையைக் கண்டறியவும்',
        'sub' => 'திறமையான தொழிலாளர்களை நாடு முழுவதும் உள்ள சிறந்த வாய்ப்புகளுடன் இணைக்கிறது.',
        'btn_worker' => 'பணியாளராகப் பதிவு செய்யுங்கள்',
        'btn_job' => 'வேலையை இடுகையிடவும்',
        'btn_search' => 'பணியாளர்களைத் தேடுங்கள்',
        'why' => 'ஏன் எங்களை தேர்வு செய்ய வேண்டும்?',
    ]
];

function t($key) {
    global $texts, $lang;
    return isset($texts[$lang][$key]) ? $texts[$lang][$key] : $texts['en'][$key];
}
?>
