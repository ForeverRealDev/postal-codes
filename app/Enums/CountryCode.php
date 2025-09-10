<?php

namespace App\Enums;

/**
 * 🌍 Enumeration of ISO 3166-1 alpha-2 country codes.
 *
 * This Backed Enum ensures type safety for country codes and provides
 * a convenient way to retrieve the complete list of codes defined
 * in the dataset.
 * 
 * Each enum case represents an available ZIP archive corresponding to a country.
 *
 * @link https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
 * @package App\Enums
 */
enum CountryCode: string
{
    /** 
     * Andorra
     * 
     * @var string
     */
    case AD = 'AD';

    /** 
     * United Arab Emirates
     * 
     * @var string
     */
    case AE = 'AE';

    /** 
     * Anguilla
     * 
     * @var string
     */
    case AI = 'AI';

    /** 
     * Albania
     * 
     * @var string
     */
    case AL = 'AL';

    /** 
     * Argentina
     * 
     * @var string
     */
    case AR = 'AR';

    /** 
     * American Samoa
     * 
     * @var string
     */
    case AS = 'AS';

    /** 
     * Austria
     * 
     * @var string
     */
    case AT = 'AT';

    /** 
     * Australia
     * 
     * @var string
     */
    case AU = 'AU';

    /** 
     * Åland Islands
     * 
     * @var string
     */
    case AX = 'AX';

    /** 
     * Azerbaijan
     * 
     * @var string
     */
    case AZ = 'AZ';

    /** 
     * Bangladesh
     * 
     * @var string
     */
    case BD = 'BD';

    /** 
     * Belgium
     * 
     * @var string
     */
    case BE = 'BE';

    /** 
     * Bulgaria
     * 
     * @var string
     */
    case BG = 'BG';

    /** 
     * Bermuda
     * 
     * @var string
     */
    case BM = 'BM';

    /** 
     * Brazil
     * 
     * @var string
     */
    case BR = 'BR';

    /** 
     * Belarus
     * 
     * @var string
     */
    case BY = 'BY';

    /** 
     * Canada
     * 
     * @var string
     */
    case CA = 'CA';

    /** 
     * Cocos (Keeling) Islands
     * 
     * @var string
     */
    case CC = 'CC';

    /** 
     * Switzerland
     * 
     * @var string
     */
    case CH = 'CH';

    /** 
     * Chile
     * 
     * @var string
     */
    case CL = 'CL';

    /** 
     * China
     * 
     * @var string
     */
    case CN = 'CN';

    /** 
     * Colombia
     * 
     * @var string
     */
    case CO = 'CO';

    /** 
     * Costa Rica
     * 
     * @var string
     */
    case CR = 'CR';

    /** 
     * Christmas Island
     * 
     * @var string
     */
    case CX = 'CX';

    /** 
     * Cyprus
     * 
     * @var string
     */
    case CY = 'CY';

    /** 
     * Czechia
     * 
     * @var string
     */
    case CZ = 'CZ';

    /** 
     * Germany
     * 
     * @var string
     */
    case DE = 'DE';

    /** 
     * Denmark
     * 
     * @var string
     */
    case DK = 'DK';

    /** 
     * Dominican Republic
     * 
     * @var string
     */
    case DO = 'DO';

    /** 
     * Algeria
     * 
     * @var string
     */
    case DZ = 'DZ';

    /** 
     * Ecuador
     * 
     * @var string
     */
    case EC = 'EC';

    /** 
     * Estonia
     * 
     * @var string
     */
    case EE = 'EE';

    /** 
     * Spain
     * 
     * @var string
     */
    case ES = 'ES';

    /** 
     * Finland
     * 
     * @var string
     */
    case FI = 'FI';

    /** 
     * Falkland Islands
     * 
     * @var string
     */
    case FK = 'FK';

    /** 
     * Micronesia
     * 
     * @var string
     */
    case FM = 'FM';

    /** 
     * Faroe Islands
     * 
     * @var string
     */
    case FO = 'FO';

    /** 
     * France
     * 
     * @var string
     */
    case FR = 'FR';

    /** 
     * United Kingdom
     * 
     * @var string
     */
    case GB = 'GB';

    /** 
     * French Guiana
     * 
     * @var string
     */
    case GF = 'GF';

    /** 
     * Guernsey
     * 
     * @var string
     */
    case GG = 'GG';

    /** 
     * Gibraltar
     * 
     * @var string
     */
    case GI = 'GI';

    /** 
     * Greenland
     * 
     * @var string
     */
    case GL = 'GL';

    /** 
     * Guadeloupe
     * 
     * @var string
     */
    case GP = 'GP';

    /** 
     * South Georgia and the South Sandwich Islands
     * 
     * @var string
     */
    case GS = 'GS';

    /** 
     * Guatemala
     * 
     * @var string
     */
    case GT = 'GT';

    /** 
     * Guam
     * 
     * @var string
     */
    case GU = 'GU';

    /** 
     * Hong Kong
     * 
     * @var string
     */
    case HK = 'HK';

    /** 
     * Heard Island and McDonald Islands
     * 
     * @var string
     */
    case HM = 'HM';

    /** 
     * Honduras
     * 
     * @var string
     */
    case HN = 'HN';

    /** 
     * Croatia
     * 
     * @var string
     */
    case HR = 'HR';

    /** 
     * Haiti
     * 
     * @var string
     */
    case HT = 'HT';

    /** 
     * Hungary
     * 
     * @var string
     */
    case HU = 'HU';

    /** 
     * Indonesia
     * 
     * @var string
     */
    case ID = 'ID';

    /** 
     * Ireland
     * 
     * @var string
     */
    case IE = 'IE';

    /** 
     * Isle of Man
     * 
     * @var string
     */
    case IM = 'IM';

    /** 
     * India
     * 
     * @var string
     */
    case IN = 'IN';

    /** 
     * British Indian Ocean Territory
     * 
     * @var string
     */
    case IO = 'IO';

    /** 
     * Iceland
     * 
     * @var string
     */
    case IS = 'IS';

    /** 
     * Italy
     * 
     * @var string
     */
    case IT = 'IT';

    /** 
     * Jersey
     * 
     * @var string
     */
    case JE = 'JE';

    /** 
     * Japan
     * 
     * @var string
     */
    case JP = 'JP';

    /** 
     * Kenya
     * 
     * @var string
     */
    case KE = 'KE';

    /** 
     * Korea (Republic of)
     * 
     * @var string
     */
    case KR = 'KR';

    /** 
     * Liechtenstein
     * 
     * @var string
     */
    case LI = 'LI';

    /** 
     * Sri Lanka
     * 
     * @var string
     */
    case LK = 'LK';

    /** 
     * Lithuania
     * 
     * @var string
     */
    case LT = 'LT';

    /** 
     * Luxembourg
     * 
     * @var string
     */
    case LU = 'LU';

    /** 
     * Latvia
     * 
     * @var string
     */
    case LV = 'LV';

    /** 
     * Morocco
     * 
     * @var string
     */
    case MA = 'MA';

    /** 
     * Monaco
     * 
     * @var string
     */
    case MC = 'MC';

    /** 
     * Moldova
     * 
     * @var string
     */
    case MD = 'MD';

    /** 
     * Marshall Islands
     * 
     * @var string
     */
    case MH = 'MH';

    /** 
     * North Macedonia
     * 
     * @var string
     */
    case MK = 'MK';

    /** 
     * Macao
     * 
     * @var string
     */
    case MO = 'MO';

    /** 
     * Northern Mariana Islands
     * 
     * @var string
     */
    case MP = 'MP';

    /** 
     * Martinique
     * 
     * @var string
     */
    case MQ = 'MQ';

    /** 
     * Malta
     * 
     * @var string
     */
    case MT = 'MT';

    /** 
     * Malawi
     * 
     * @var string
     */
    case MW = 'MW';

    /** 
     * Mexico
     * 
     * @var string
     */
    case MX = 'MX';

    /** 
     * Malaysia
     * 
     * @var string
     */
    case MY = 'MY';

    /** 
     * New Caledonia
     * 
     * @var string
     */
    case NC = 'NC';

    /** 
     * Norfolk Island
     * 
     * @var string
     */
    case NF = 'NF';

    /** 
     * Netherlands
     * 
     * @var string
     */
    case NL = 'NL';

    /** 
     * Norway
     * 
     * @var string
     */
    case NO = 'NO';

    /** 
     * Nauru
     * 
     * @var string
     */
    case NR = 'NR';

    /** 
     * Niue
     * 
     * @var string
     */
    case NU = 'NU';

    /** 
     * New Zealand
     * 
     * @var string
     */
    case NZ = 'NZ';

    /** 
     * Panama
     * 
     * @var string
     */
    case PA = 'PA';

    /** 
     * Peru
     * 
     * @var string
     */
    case PE = 'PE';

    /** 
     * French Polynesia
     * 
     * @var string
     */
    case PF = 'PF';

    /** 
     * Philippines
     * 
     * @var string
     */
    case PH = 'PH';

    /** 
     * Pakistan
     * 
     * @var string
     */
    case PK = 'PK';

    /** 
     * Poland
     * 
     * @var string
     */
    case PL = 'PL';

    /** 
     * Saint Pierre and Miquelon
     * 
     * @var string
     */
    case PM = 'PM';

    /** 
     * Pitcairn
     * 
     * @var string
     */
    case PN = 'PN';

    /** 
     * Puerto Rico
     * 
     * @var string
     */
    case PR = 'PR';

    /** 
     * Portugal
     * 
     * @var string
     */
    case PT = 'PT';

    /** 
     * Palau
     * 
     * @var string
     */
    case PW = 'PW';

    /** 
     * Réunion
     * 
     * @var string
     */
    case RE = 'RE';

    /** 
     * Romania
     * 
     * @var string
     */
    case RO = 'RO';

    /** 
     * Serbia
     * 
     * @var string
     */
    case RS = 'RS';

    /** 
     * Russia
     * 
     * @var string
     */
    case RU = 'RU';

    /** 
     * Sweden
     * 
     * @var string
     */
    case SE = 'SE';

    /** 
     * Singapore
     * 
     * @var string
     */
    case SG = 'SG';

    /** 
     * Slovenia
     * 
     * @var string
     */
    case SI = 'SI';

    /** 
     * Svalbard and Jan Mayen
     * 
     * @var string
     */
    case SJ = 'SJ';

    /** 
     * Slovakia
     * 
     * @var string
     */
    case SK = 'SK';

    /** 
     * San Marino
     * 
     * @var string
     */
    case SM = 'SM';

    /** 
     * Turks and Caicos Islands
     * 
     * @var string
     */
    case TC = 'TC';

    /** 
     * Thailand
     * 
     * @var string
     */
    case TH = 'TH';

    /** 
     * Turkey
     * 
     * @var string
     */
    case TR = 'TR';

    /** 
     * Ukraine
     * 
     * @var string
     */
    case UA = 'UA';

    /** 
     * United States
     * 
     * @var string
     */
    case US = 'US';

    /** 
     * Uruguay
     * 
     * @var string
     */
    case UY = 'UY';

    /** 
     * Holy See (Vatican City State)
     * 
     * @var string
     */
    case VA = 'VA';

    /** 
     * Virgin Islands (U.S.)
     * 
     * @var string
     */
    case VI = 'VI';

    /** 
     * Wallis and Futuna
     * 
     * @var string
     */
    case WF = 'WF';

    /** 
     * Samoa
     * 
     * @var string
     */
    case WS = 'WS';

    /** 
     * Mayotte
     * 
     * @var string
     */
    case YT = 'YT';

    /** 
     * South Africa
     * 
     * @var string
     */
    case ZA = 'ZA';

    /**
     * Returns a list of all country codes.
     *
     * @return array<int,string>
     */
    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
