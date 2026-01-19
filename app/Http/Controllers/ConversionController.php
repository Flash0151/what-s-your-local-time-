<?php

namespace App\Http\Controllers;

use App\Models\Conversion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ConversionController extends Controller
{
    public function index()
    {
        $timezones = $this->getTimezoneData();
        return view('index', compact('timezones'));
    }

    private function getTimezoneData()
    {
        $timezoneIdentifiers = timezone_identifiers_list();
        $data = [];
        $popularCountries = ['US', 'GB', 'CA', 'AU', 'IN', 'EG', 'AE', 'DE', 'FR', 'JP', 'BR'];

        foreach ($timezoneIdentifiers as $id) {
            $parts = explode('/', $id);
            
            // Handle single-part timezones like UTC, GMT
            if (count($parts) < 2) {
                $city = $id;
                $country = 'Global';
                $countryCode = 'UN'; // United Nations / International
            } else {
                $city = str_replace('_', ' ', end($parts));
                $tz = new \DateTimeZone($id);
                $location = $tz->getLocation();
                $countryCode = $location ? $location['country_code'] : null;
                $country = $this->getCountryName($countryCode) ?? $parts[0];
            }
            
            $flag = $this->getFlagEmoji($countryCode);
            
            // Get timezone abbreviation (e.g., EET, GMT)
            $abbr = Carbon::now($id)->format('T');

            $data[] = [
                'id' => $id,
                'city' => $city,
                'country' => $country,
                'country_code' => $countryCode,
                'flag' => $flag,
                'abbr' => $abbr,
                'popular' => in_array($countryCode, $popularCountries),
                'search' => strtolower("$city $country $countryCode $id $abbr")
            ];
        }

        return $data;
    }

    private function getCountryName($code)
    {
        if (!$code) return null;
        $countries = [
            'AF' => 'Afghanistan', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AS' => 'American Samoa', 'AD' => 'Andorra',
            'AO' => 'Angola', 'AI' => 'Anguilla', 'AQ' => 'Antarctica', 'AG' => 'Antigua and Barbuda', 'AR' => 'Argentina',
            'AM' => 'Armenia', 'AW' => 'Aruba', 'AU' => 'Australia', 'AT' => 'Austria', 'AZ' => 'Azerbaijan',
            'BS' => 'Bahamas', 'BH' => 'Bahrain', 'BD' => 'Bangladesh', 'BB' => 'Barbados', 'BY' => 'Belarus',
            'BE' => 'Belgium', 'BZ' => 'Belize', 'BJ' => 'Benin', 'BM' => 'Bermuda', 'BT' => 'Bhutan',
            'BO' => 'Bolivia', 'BA' => 'Bosnia and Herzegovina', 'BW' => 'Botswana', 'BR' => 'Brazil', 'IO' => 'British Indian Ocean Territory',
            'BN' => 'Brunei Darussalam', 'BG' => 'Bulgaria', 'BF' => 'Burkina Faso', 'BI' => 'Burundi', 'KH' => 'Cambodia',
            'CM' => 'Cameroon', 'CA' => 'Canada', 'CV' => 'Cape Verde', 'KY' => 'Cayman Islands', 'CF' => 'Central African Republic',
            'TD' => 'Chad', 'CL' => 'Chile', 'CN' => 'China', 'CX' => 'Christmas Island', 'CC' => 'Cocos (Keeling) Islands',
            'CO' => 'Colombia', 'KM' => 'Comoros', 'CG' => 'Congo', 'CD' => 'Congo, Democratic Republic of the', 'CK' => 'Cook Islands',
            'CR' => 'Costa Rica', 'CI' => 'Cote d\'Ivoire', 'HR' => 'Croatia', 'CU' => 'Cuba', 'CY' => 'Cyprus',
            'CZ' => 'Czech Republic', 'DK' => 'Denmark', 'DJ' => 'Djibouti', 'DM' => 'Dominica', 'DO' => 'Dominican Republic',
            'EC' => 'Ecuador', 'EG' => 'Egypt', 'SV' => 'El Salvador', 'GQ' => 'Equatorial Guinea', 'ER' => 'Eritrea',
            'EE' => 'Estonia', 'ET' => 'Ethiopia', 'FK' => 'Falkland Islands (Malvinas)', 'FO' => 'Faroe Islands', 'FJ' => 'Fiji',
            'FI' => 'Finland', 'FR' => 'France', 'GF' => 'French Guiana', 'PF' => 'French Polynesia', 'TF' => 'French Southern Territories',
            'GA' => 'Gabon', 'GM' => 'Gambia', 'GE' => 'Georgia', 'DE' => 'Germany', 'GH' => 'Ghana',
            'GI' => 'Gibraltar', 'GR' => 'Greece', 'GL' => 'Greenland', 'GD' => 'Grenada', 'GP' => 'Guadeloupe',
            'GU' => 'Guam', 'GT' => 'Guatemala', 'GG' => 'Guernsey', 'GN' => 'Guinea', 'GW' => 'Guinea-Bissau',
            'GY' => 'Guyana', 'HT' => 'Haiti', 'HM' => 'Heard Island and McDonald Islands', 'VA' => 'Holy See (Vatican City State)', 'HN' => 'Honduras',
            'HK' => 'Hong Kong', 'HU' => 'Hungary', 'IS' => 'Iceland', 'IN' => 'India', 'ID' => 'Indonesia',
            'IR' => 'Iran, Islamic Republic of', 'IQ' => 'Iraq', 'IE' => 'Ireland', 'IM' => 'Isle of Man', 'IL' => 'Israel',
            'IT' => 'Italy', 'JM' => 'Jamaica', 'JP' => 'Japan', 'JE' => 'Jersey', 'JO' => 'Jordan',
            'KZ' => 'Kazakhstan', 'KE' => 'Kenya', 'KI' => 'Kiribati', 'KP' => 'Korea, Democratic People\'s Republic of', 'KR' => 'Korea, Republic of',
            'KW' => 'Kuwait', 'KG' => 'Kyrgyzstan', 'LA' => 'Lao People\'s Democratic Republic', 'LV' => 'Latvia', 'LB' => 'Lebanon',
            'LS' => 'Lesotho', 'LR' => 'Liberia', 'LY' => 'Libyan Arab Jamahiriya', 'LI' => 'Liechtenstein', 'LT' => 'Lithuania',
            'LU' => 'Luxembourg', 'MO' => 'Macao', 'MK' => 'Macedonia, the former Yugoslav Republic of', 'MG' => 'Madagascar', 'MW' => 'Malawi',
            'MY' => 'Malaysia', 'MV' => 'Maldives', 'ML' => 'Malini', 'MT' => 'Malta', 'MH' => 'Marshall Islands',
            'MQ' => 'Martinique', 'MR' => 'Mauritania', 'MU' => 'Mauritius', 'YT' => 'Mayotte', 'MX' => 'Mexico',
            'FM' => 'Micronesia, Federated States of', 'MD' => 'Moldova, Republic of', 'MC' => 'Monaco', 'MN' => 'Mongolia', 'ME' => 'Montenegro',
            'MS' => 'Montserrat', 'MA' => 'Morocco', 'MZ' => 'Mozambique', 'MM' => 'Myanmar', 'NA' => 'Namibia',
            'NR' => 'Nauru', 'NP' => 'Nepal', 'NL' => 'Netherlands', 'AN' => 'Netherlands Antilles', 'NC' => 'New Caledonia',
            'NZ' => 'New Zealand', 'NI' => 'Nicaragua', 'NE' => 'Niger', 'NG' => 'Nigeria', 'NU' => 'Niue',
            'NF' => 'Norfolk Island', 'MP' => 'Northern Mariana Islands', 'NO' => 'Norway', 'OM' => 'Oman', 'PK' => 'Pakistan',
            'PW' => 'Palau', 'PS' => 'Palestinian Territory, Occupied', 'PA' => 'Panama', 'PG' => 'Papua New Guinea', 'PY' => 'Paraguay',
            'PE' => 'Peru', 'PH' => 'Philippines', 'PN' => 'Pitcairn', 'PL' => 'Poland', 'PT' => 'Portugal',
            'PR' => 'Puerto Rico', 'QA' => 'Qatar', 'RE' => 'Reunion', 'RO' => 'Romania', 'RU' => 'Russian Federation',
            'RW' => 'Rwanda', 'BL' => 'Saint Barthelemy', 'SH' => 'Saint Helena', 'KN' => 'Saint Kitts and Nevis', 'LC' => 'Saint Lucia',
            'MF' => 'Saint Martin', 'PM' => 'Saint Pierre and Miquelon', 'VC' => 'Saint Vincent and the Grenadines', 'WS' => 'Samoa', 'SM' => 'San Marino',
            'ST' => 'Sao Tome and Principe', 'SA' => 'Saudi Arabia', 'SN' => 'Senegal', 'RS' => 'Serbia', 'SC' => 'Seychelles',
            'SL' => 'Sierra Leone', 'SG' => 'Singapore', 'SK' => 'Slovakia', 'SI' => 'Slovenia', 'SB' => 'Solomon Islands',
            'SO' => 'Somalia', 'ZA' => 'South Africa', 'GS' => 'South Georgia and the South Sandwich Islands', 'ES' => 'Spain', 'LK' => 'Sri Lanka',
            'SD' => 'Sudan', 'SR' => 'Suriname', 'SJ' => 'Svalbard and Jan Mayen', 'SZ' => 'Swaziland', 'SE' => 'Sweden',
            'CH' => 'Switzerland', 'SY' => 'Syrian Arab Republic', 'TW' => 'Taiwan, Province of China', 'TJ' => 'Tajikistan', 'TZ' => 'Tanzania, United Republic of',
            'TH' => 'Thailand', 'TL' => 'Timor-Leste', 'TG' => 'Togo', 'TK' => 'Tokelau', 'TO' => 'Tonga',
            'TT' => 'Trinidad and Tobago', 'TN' => 'Tunisia', 'TR' => 'Turkey', 'TM' => 'Turkmenistan', 'TC' => 'Turks and Caicos Islands',
            'TV' => 'Tuvalu', 'UG' => 'Uganda', 'UA' => 'Ukraine', 'AE' => 'United Arab Emirates', 'GB' => 'United Kingdom',
            'US' => 'United States', 'UM' => 'United States Minor Outlying Islands', 'UY' => 'Uruguay', 'UZ' => 'Uzbekistan', 'VU' => 'Vanuatu',
            'VE' => 'Venezuela', 'VN' => 'Viet Nam', 'VG' => 'Virgin Islands, British', 'VI' => 'Virgin Islands, U.S.', 'WF' => 'Wallis and Futuna',
            'EH' => 'Western Sahara', 'YE' => 'Yemen', 'ZM' => 'Zambia', 'ZW' => 'Zimbabwe',
        ];
        return $countries[$code] ?? null;
    }

    private function getFlagEmoji($code)
    {
        if (!$code || $code === 'UN') return '🌐';
        $code = strtoupper($code);
        $offset = 0x1F1E6 - ord('A');
        return mb_chr(ord($code[0]) + $offset, 'UTF-8') . mb_chr(ord($code[1]) + $offset, 'UTF-8');
    }

    public function convert(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'hour' => 'required|string',
            'minute' => 'required|string',
            'ampm' => 'required|string|in:AM,PM',
            'from_timezone' => 'required|string',
            'to_timezones' => 'required|array|min:1',
        ]);

        $hour = str_pad($request->hour, 2, '0', STR_PAD_LEFT);
        $minute = str_pad($request->minute, 2, '0', STR_PAD_LEFT);
        $originalTimeStr = $request->date . ' ' . $hour . ':' . $minute . ' ' . $request->ampm;
        
        // Explicitly create the time in the source timezone and convert to UTC for storage
        try {
            $originalTime = Carbon::createFromFormat('Y-m-d h:i A', $originalTimeStr, $request->from_timezone)
                ->setTimezone('UTC');
        } catch (\Exception $e) {
            // Fallback if format is slightly different
            $originalTime = Carbon::parse($originalTimeStr, $request->from_timezone)->setTimezone('UTC');
        }
        
        $conversion = Conversion::create([
            'share_id' => Str::random(10),
            'original_time' => $originalTime,
            'from_timezone' => $request->from_timezone,
            'to_timezones' => $request->to_timezones,
        ]);

        return redirect()->route('share', ['share_id' => $conversion->share_id]);
    }

    public function share($share_id)
    {
        $conversion = Conversion::where('share_id', $share_id)->firstOrFail();
        
        // Use a separate variable to ensure the timezone shift is preserved
        $originalTime = $conversion->original_time->copy()->setTimezone($conversion->from_timezone);
        
        $timezones = $this->getTimezoneData();

        $results = [];
        foreach ($conversion->to_timezones as $tzId) {
            $convertedTime = $originalTime->copy()->setTimezone($tzId);
            
            // Day change warning - compare calendar dates
            $originalDate = $originalTime->format('Y-m-d');
            $convertedDate = $convertedTime->format('Y-m-d');
            
            $warning = null;
            if ($convertedDate > $originalDate) {
                $diff = (strtotime($convertedDate) - strtotime($originalDate)) / 86400;
                $diff = round($diff);
                $warning = "Next day (+" . $diff . " day" . ($diff > 1 ? 's' : '') . ")";
            } elseif ($convertedDate < $originalDate) {
                $diff = (strtotime($originalDate) - strtotime($convertedDate)) / 86400;
                $diff = round($diff);
                $warning = "Previous day (-" . $diff . " day" . ($diff > 1 ? 's' : '') . ")";
            }

            $tzData = collect($timezones)->firstWhere('id', $tzId);

            $results[] = [
                'timezone' => $tzId,
                'city' => $tzData['city'] ?? $tzId,
                'flag' => $tzData['flag'] ?? '🌐',
                'abbr' => $tzData['abbr'] ?? '',
                'time' => $convertedTime,
                'warning' => $warning,
                'emoji' => $this->getEmojiClock($convertedTime->hour),
            ];
        }

        $googleCalendarUrl = $this->getGoogleCalendarUrl($conversion, $originalTime);

        return view('share', [
            'conversion' => $conversion,
            'originalTime' => $originalTime,
            'results' => $results,
            'googleCalendarUrl' => $googleCalendarUrl
        ]);
    }

    private function getGoogleCalendarUrl($conversion, $originalTime)
    {
        // Google Calendar expects UTC time for the dates
        $start = $originalTime->copy()->setTimezone('UTC')->format('Ymd\THis\Z');
        $end = $originalTime->copy()->setTimezone('UTC')->addHour()->format('Ymd\THis\Z');
        $title = urlencode("Meeting (What's your local time?)");
        $details = urlencode("Converted via What's your local time?: " . route('share', $conversion->share_id));
        return "https://www.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$start}/{$end}&details={$details}&sf=true&output=xml";
    }

    private function getEmojiClock($hour)
    {
        if ($hour >= 5 && $hour < 12) return '🌅'; // Morning
        if ($hour >= 12 && $hour < 17) return '☀️'; // Afternoon
        if ($hour >= 17 && $hour < 21) return '🌇'; // Evening
        return '🌙'; // Night
    }
}
